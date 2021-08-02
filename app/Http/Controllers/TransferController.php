<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transfer;
use App\Models\Customer;
use App\Models\Branch;
use App\Models\Currency;
use App\Exports\TransferExport;
use App\Exports\TransferIndexExport;
use App\Exports\TransferIndexExcelExport;
use Dompdf\Dompdf;
use App\Imports\TransferImport;
use Maatwebsite\Excel\Facades\Excel;
use Response;
use Auth;
use Illuminate\Support\Facades\Gate;
use App\Exports\CustomerTransferExport;
use DateTime;
use Carbon\Carbon;

class TransferController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        
        $filters=array();
        $branch_id='All';
        $type='All';
        $provider='All';
        $date=array();
        $startDate=date('Y-m-01');
        $startTime=date('00:00:00');
        $endDate=date('Y-m-t');
        $endTime=date('23:59:59');
        return redirect('/transfer/filtered/'.$startDate.'/'.$startTime.'/'.$endDate.'/'.$endTime.'/'.$branch_id.'/'.$type.'/'.$provider);
    }

    public function filter(Request $request){
        $input=$request->all();
        $dates=explode(' ', $input['datetimes']);
        $startDate=$dates[0];
        $startTime=$dates[1];
        $endDate=$dates[3];
        $endTime=$dates[4];
        $branch_id=$input['branch_id'];
        $type=$input['type'];
        $provider=$input['provider'];
        return redirect('/transfer/filtered/'.$startDate.'/'.$startTime.'/'.$endDate.'/'.$endTime.'/'.$branch_id.'/'.$type.'/'.$provider);
    }

    public function filtered($startDate, $startTime, $endDate, $endTime,$branch_id,$type, $provider){

        $filters=array();
        $filters['branch_id']=$branch_id;
        $filters['type']=$type;
        $filters['provider']=$provider;
        $date=array();
        $date['startDate']=$startDate;
        $date['startTime']=$startTime;
        $date['endDate']=$endDate;
        $date['endTime']=$endTime;
        $query=$this->generateQuery($startDate, $startTime, $endDate, $endTime,$branch_id,$type,$provider);
        $transfers=$query->paginate(20);
        $clonedQuery = clone $query;
        $totalSending=$clonedQuery->where('type','=','Sending Funds')->sum('amount');
        $clonedQuery2 = clone $query;
        $totalReceiving=$clonedQuery2->where('type','=','Receiving Funds')->sum('amount');
        $branches=Branch::all();
        
        return view('transfer.index', compact('transfers','branches','filters','date','totalSending','totalReceiving'));
    }

    // public function indexExcel($startDate, $startTime, $endDate, $endTime,$branch_id,$type,$provider)
    // {   
    //     if (Gate::denies('generate_excel_reports', Auth()->user())) {
    //         return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
    //     }

    //     return (new TransferIndexExcelExport($startDate, $startTime, $endDate, $endTime,$branch_id,$type,$provider))->download('Money Transfer Export Report.xlsx');
    // }

    public function indexExcel($startDate, $startTime, $endDate, $endTime,$branch_id,$type,$provider){

         if (Gate::denies('generate_excel_reports', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
     return Excel::download(new TransferIndexExcelExport($startDate, $startTime, $endDate, $endTime,$branch_id,$type,$provider), 'Money Transfer.xlsx');

        }

    public function generateQuery($startDate, $startTime, $endDate, $endTime,$branch_id,$type,$provider){
        
        $startTimeStamp=$startDate.' '.$startTime;
        $endTimeStamp=$endDate.' '.$endTime;
        if($branch_id=='All'){ $branch_id = false; }
        if($type=='All'){ $type = false; }
        if($provider=='All'){ $provider = false; }

        $query=Transfer::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->orderBy('created_at','desc');
        return $query;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        //
        if (Gate::denies('create_transaction', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        $customer=Customer::find($id);
        $branches=Branch::all();
        $currencies =Currency::all();
        return view('transfer.create',compact('customer','branches','currencies'));
    }

    public function pdf($id)
    {
        $transfer=Transfer::findOrFail($id);
        $html = view('transfer.pdf', compact('transfer'))->render();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'potrait');
        $dompdf->set_paper(array(0,0,204,600));
        $dompdf->render();
        $dompdf->stream('Transfer -  '.$transfer->id, array("Attachment" => false));
    }

    public function excel($id)
    {
        $transfer=Transfer::find($id);
        return (new TransferExport($id))->download('Transfer-'.$id.' -'.$transfer->customer->name.'-'.$transfer->date.'.xlsx');
    }

   
    public function fileTransferExcel($id){
     return Excel::download(new CustomerTransferExport($id), 'Money Transfer.xlsx');

        }

    public function import()
    {
        $branches=Branch::all();
        return view('transfer.import',compact('branches'));
    }


    public function importSave(Request $request)
    {
        $input=$request->all();
        if(!isset($input['file'])){
            return redirect('/importTransfer')->with('status','An excel file was not uploaded as required');
        }
        $rows = Excel::toArray(new TransferImport, $request->file('file'));
        $x=1;
        //MoneyGram
        /*Agent Id, Currency Code, Time, Employee Number, Receiver Name, Reference Number, Serial Number, Transaction Type, User Id, Amount, Exchange Rate, Fee, Processing Fee, Sender, User Name, Total Amount */

        //Western union log
        /*Originating Country Code, Originating Currency Code, Terminal ID, Op. ID, Superv. Op. ID, Username, MTCN, Receiver Name, Sender, Destination Country Code, Destination Currency Code, Type, Creation Date, Principal Amount, Charge, Delivery Charge, Message Charge, Promotion Discount, Collect Amount, Exchange Rate, Expected Payout Amount, Total Charges, Total Taxes, Payment Type*/

       /* 'branch_id', 'customer_id', 'transfer_provider', 'number', 'type', 'amount', 'date', 'time', 'sending_to_address', 'sending_to_phone', 'sending_to_email', 'receiving_from_address', 'receiving_from_phone', 'receiving_from_email', 'source_of_funds', 'purpose_of_transfer', 'relationship', 'supporting_evidence', 'comments','sending_to_name','receiving_from_name', 'user_id','local'*/

        /*'first_name', 'last_name', 'email', 'phone', 'occupation', 'comment','user_id','picture','local'*/
        $isFirst = true;
        foreach ($rows[0] as $row) {
            if ($isFirst) {
                $isFirst = false;
                continue;
            }   
            if($input['transfer_provider']=='Money Gram'){
                $name=explode(' ', $row[4]);
                $customerD=['first_name'=>$name['0']?? 'Unknown', 'middle_name'=>$name['1']?? '', 'last_name'=>$name['2']?? '', 'comment'=>'Auto generated from excel import','user_id'=>Auth::user()->id,'kyc_user'=>Auth::user()->id, 'last_kyc'=>date('Y-m-d')];
                $customer=Customer::create($customerD);
                if($row[7] =='MoneyGram Receive'){
                    $type='Receiving Funds';
                }
                else{
                    $type='Sending Funds';
                }

                $transferD=['branch_id'=>$input['branch_id'], 'customer_id'=>$customer->id, 'transfer_provider'=>'Money Gram', 'number'=>$row[5], 'type'=>$type, 'amount'=>$row[9], 'date'=>$input['date'], 'time'=>date('H:i:s'), 'sending_to_address'=>$row[13], 'receiving_from_address'=>$row[13],'comments'=>'Auto generated from excel import', 'user_id'=>Auth::user()->id];
                $transfer=Transfer::create($transferD);
            }
            elseif($input['transfer_provider']=='Western Union'){

                if($input['type']=='Receiving Funds'){
                    $name=explode(' ', $row[7]);
                }
                else{
                    $name=explode(' ', $row[8]);
                }

                $customerD=['first_name'=>$name['0']?? 'Unknown', 'last_name'=>$name['1']?? 'Unknown', 'comment'=>'Auto generated from excel import','user_id'=>Auth::user()->id,'kyc_user'=>Auth::user()->id, 'last_kyc'=>date('Y-m-d')];

                $customer=Customer::create($customerD);
                $transferD=['branch_id'=>$input['branch_id'], 'customer_id'=>$customer->id, 'transfer_provider'=>'Western Union', 'number'=>$row[6], 'type'=>$input['type'], 'amount'=>$row[14], 'date'=>$input['date'], 'time'=>date('H:i:s'), 'sending_to_address'=>$row[8], 'receiving_from_address'=>$row[7],'sending_to_name'=>$row[8],'receiving_from_name'=>$row[7],'comments'=>'Auto generated from excel import', 'user_id'=>Auth::user()->id];
                $transfer=Transfer::create($transferD);

            }
            $x++;
          }

        return redirect('/transfer')->with('status','Import was completed succesfully');
    }





    public function importSingleSave(Request $request)
    {
        $input=$request->all();
        if(!isset($input['file'])){
            return redirect('/importTransfer')->with('status','An excel file was not uploaded as required');
        }

        foreach($request->file('file') as $file)
        {    
        $rows = Excel::toArray(new TransferImport, $file);
        $name=explode(' ', $rows[0][5][1]);
        $customerD=array();
        $customerD=['first_name'=>$name['0']?? 'Unknown','middle_name'=>$name['1']?? '', 'last_name'=>$name['2']?? '', 'comment'=>'Auto generated from excel import','user_id'=>Auth::user()->id,'kyc_user'=>Auth::user()->id, 'last_kyc'=>date('Y-m-d')];
        $customer=Customer::create($customerD);
/*        dd($rows);*/
        for($x=0;$x<count($rows); $x++){

            $transferD=array();
            if(stripos($rows[$x][2][1], 'mg')!==false){
               $input['transfer_provider']='Money Gram'; 
            }
            elseif(stripos($rows[$x][2][1], 'wu')!==false){
               $input['transfer_provider'] ='Western Union';
            }
            else{
               $input['transfer_provider'] ='Not set';
            }

            if(stripos($rows[$x][1][1], 'garden')!==false){
               $input['branch_id']=1; 
            }
            elseif(stripos($rows[$x][1][1], 'junction')!==false){
               $input['branch_id'] =2;
            }
            elseif(stripos($rows[$x][1][1], 'two')!==false){
               $input['branch_id'] =3;
            }
            else{
                $input['branch_id'] =NULL;
            }

            if(stripos($rows[$x][3][1], 'send')!==false){
               $input['type']='Sending Funds'; 
            }
            elseif(stripos($rows[$x][3][1], 'receive')!==false){
               $input['type']='Receiving Funds'; 
            }
            else{
               $input['type'] ='Not set';
            }

            $input['date'] = Carbon::parse($rows[$x][4][1])->format('Y-m-d');
            $transferD=['branch_id'=>$input['branch_id'], 'customer_id'=>$customer->id, 'transfer_provider'=>$input['transfer_provider'], 'number'=>$rows[$x][2][1], 'type'=>$input['type'], 
                'amount'=>(int)preg_replace('/[^0-9.]+/', '', $rows[$x][3][1]), 'date'=>$input['date'], 'time'=>'00:00:00', 'sending_to_address'=>$rows[$x][10][1], 'receiving_from_address'=>$rows[$x][10][1],'sending_to_name'=>$rows[$x][6][1],'receiving_from_name'=>$rows[$x][6][1],'sending_to_phone'=>$rows[$x][7][1],'receiving_from_phone'=>$rows[$x][7][1],'source_of_funds'=>$rows[$x][11][1], 'purpose_of_transfer'=>$rows[$x][12][1], 'occupation'=>$rows[$x][10][1], 'relationship'=>$rows[$x][13][1], 'comments'=>$rows[$x][15][1], 'user_id'=>Auth::user()->id];
                $transfer=Transfer::create($transferD);
            }
        }


        return redirect('/transfer')->with('status','Import was completed succesfully');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
        'branch_id'=> 'required',
        'customer_id'=> 'required',
        'transfer_provider'=> 'required',
        'type'=> 'required',
        'date'=> 'required',
        'time'=> 'required',
        ]);
        
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $file=$request->file('supporting_evidence');
        if(isset($file)){
                $input['supporting_evidence']= 'storage/app/'.$request->file('supporting_evidence')->store('uploads');
        }
        $transfer=Transfer::create($input);
        return redirect('/transfer/'.$transfer->id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $transfer=Transfer::findorfail($id);
        
        return view('transfer.show', compact('transfer'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        if (Gate::denies('edit_transaction', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        $transfer=Transfer::findorfail($id);
        $customer=Customer::find($id);
        $branches=Branch::all();
        
        return view('transfer.edit', compact('transfer','customer','branches'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
        'branch_id'=> 'required',
        'customer_id'=> 'required',
        'transfer_provider'=> 'required',
        'number'=> 'required',
        'type'=> 'required',
        'amount'=> 'required',
        'date'=> 'required',
        'time'=> 'required',
        ]);
        
        $input=$request->all();
        $input['user_id']=Auth::user()->id;

        $file=$request->file('supporting_evidence');
        if(isset($file)){
                $input['supporting_evidence']= 'storage/app/'.$request->file('supporting_evidence')->store('uploads');
        }
        $transfer=Transfer::findorfail($id);
        $transfer->update($input);
        return redirect('/transfer/'.$transfer->id)->with('status','Transfer was updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        if (Gate::denies('delete_transaction', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        $transfer=Transfer::findorfail($id);
        $transfer->delete();
        return redirect('/transfer')->with('status','Transfer was deleted successfully');
    }

    public function downloadFile(){

        $file = public_path()."/sampleData/transfer-sample.xlsx";
        $headers = array('Content-Type: application/xlsx',);
        return Response::download($file, 'transfer-sample.xlsx',$headers);
    }

}
