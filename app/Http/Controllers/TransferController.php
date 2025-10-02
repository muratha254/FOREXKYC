<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transfer;
use App\Models\TransferProvider;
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
        $transferProviders=TransferProvider::all();
        
        return view('transfer.index', compact('transfers','branches','filters','date','totalSending','totalReceiving','transferProviders'));
    }

    public function escalatedindex()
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
        return redirect('/escalated/transfer/filtered/'.$startDate.'/'.$startTime.'/'.$endDate.'/'.$endTime.'/'.$branch_id.'/'.$type.'/'.$provider);
    }

    public function escalatedFilter(Request $request){
        $input=$request->all();
        $dates=explode(' ', $input['datetimes']);
        $startDate=$dates[0];
        $startTime=$dates[1];
        $endDate=$dates[3];
        $endTime=$dates[4];
        $branch_id=$input['branch_id'];
        $type=$input['type'];
        $provider=$input['provider'];
        return redirect('/escalated/transfer/filtered/'.$startDate.'/'.$startTime.'/'.$endDate.'/'.$endTime.'/'.$branch_id.'/'.$type.'/'.$provider);
    }

    public function escalatedFiltered($startDate, $startTime, $endDate, $endTime,$branch_id,$type, $provider){

        $filters=array();
        $filters['branch_id']=$branch_id;
        $filters['type']=$type;
        $filters['provider']=$provider;
        $date=array();
        $date['startDate']=$startDate;
        $date['startTime']=$startTime;
        $date['endDate']=$endDate;
        $date['endTime']=$endTime;
        $query=$this->generateEscalatedQuery($startDate, $startTime, $endDate, $endTime,$branch_id,$type,$provider);
        $transfers=$query->paginate(20);
        $clonedQuery = clone $query;
        $totalSending=$clonedQuery->where('type','=','Sending Funds')->sum('amount');
        $clonedQuery2 = clone $query;
        $totalReceiving=$clonedQuery2->where('type','=','Receiving Funds')->sum('amount');
        $branches=Branch::all();
        $transferProviders=TransferProvider::all();
        
        return view('transfer.escalatedIndex', compact('transfers','branches','filters','date','totalSending','totalReceiving','transferProviders'));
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
                    return $query->where('transfer_provider_id', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->orderBy('created_at','desc');
        return $query;
    }

    public function generateEscalatedQuery($startDate, $startTime, $endDate, $endTime,$branch_id,$type,$provider){
        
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
                    return $query->where('transfer_provider_id', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->whereNotNull('compliance_comments')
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
        $transferProviders=TransferProvider::all();
        return view('transfer.create',compact('customer','branches','currencies','transferProviders'));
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
        $transferProviders=TransferProvider::all();
        return view('transfer.import',compact('branches','transferProviders'));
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
            $transferProvider=TransferProvider::find($input['transfer_provider_id']);
            if($transferProvider->name=='Money Gram'){
                $name=explode(' ', $row[4]);
                $customerD=['first_name'=>$name['0']?? 'Unknown', 'middle_name'=>$name['1']?? '', 'last_name'=>$name['2']?? '', 'comment'=>'Auto generated from excel import','user_id'=>Auth::user()->id,'kyc_user'=>Auth::user()->id, 'last_kyc'=>date('Y-m-d')];
                $customer=Customer::create($customerD);
                if($row[7] =='MoneyGram Receive'){
                    $type='Receiving Funds';
                }
                else{
                    $type='Sending Funds';
                }

                $transferD=['branch_id'=>$input['branch_id'], 'customer_id'=>$customer->id, 'transfer_provider_id'=>$transferProvider->id, 'number'=>$row[5], 'type'=>$type, 'amount'=>$row[15], 'date'=>$input['date'], 'time'=>date('H:i:s'), 'sending_to_address'=>$row[13], 'receiving_from_address'=>$row[13],'comments'=>'Auto generated from excel import', 'user_id'=>Auth::user()->id];
                $transfer=Transfer::create($transferD);
            }
            elseif($transferProvider->name=='Western Union'){

                if($input['type']=='Receiving Funds'){
                    $name=explode(' ', $row[7]);
                    $amount=$row[21];
                }
                else{
                    $name=explode(' ', $row[8]);
                    $amount=$row[19];
                }

                $customerD=['first_name'=>$name['0']?? 'Unknown', 'middle_name'=>$name['1']?? '', 'last_name'=>$name['2']?? '', 'comment'=>'Auto generated from excel import','user_id'=>Auth::user()->id,'kyc_user'=>Auth::user()->id, 'last_kyc'=>date('Y-m-d')];

                $customer=Customer::create($customerD);
                $transferD=['branch_id'=>$input['branch_id'], 'customer_id'=>$customer->id, 'transfer_provider_id'=>$transferProvider->id, 'number'=>$row[6], 'type'=>$input['type'], 'amount'=>$amount, 'date'=>$input['date'], 'time'=>date('H:i:s'), 'sending_to_address'=>$row[7], 'receiving_from_address'=>$row[8],'sending_to_name'=>$row[7],'receiving_from_name'=>$row[8],'comments'=>'Auto generated from excel import', 'user_id'=>Auth::user()->id];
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
                $transferProvider=TransferProvider::where('name','like','%Money Gram%')->first();
               $input['transfer_provider_id']=$transferProvider->id; 
            }
            elseif(stripos($rows[$x][2][1], 'wu')!==false){
                $transferProvider=TransferProvider::where('name','like','%Western Union%')->first();
               $input['transfer_provider_id'] =$transferProvider->id;
            }
            else{
               $input['transfer_provider_id'] =null;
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
            $transferD=['branch_id'=>$input['branch_id'], 'customer_id'=>$customer->id, 'transfer_provider_id'=>$input['transfer_provider_id'], 'number'=>$rows[$x][2][1], 'type'=>$input['type'], 
                'amount'=>(int)preg_replace('/[^0-9.]+/', '', $rows[$x][3][1]), 'date'=>$input['date'], 'time'=>'00:00:00', 'sending_to_address'=>$rows[$x][10][1], 'receiving_from_address'=>$rows[$x][10][1],'sending_to_name'=>$rows[$x][6][1],'receiving_from_name'=>$rows[$x][6][1],'sending_to_phone'=>$rows[$x][7][1],'receiving_from_phone'=>$rows[$x][7][1],'source_of_funds'=>$rows[$x][11][1], 'purpose_of_transfer'=>$rows[$x][12][1], 'occupation'=>$rows[$x][10][1], 'relationship'=>$rows[$x][13][1], 'comments'=>$rows[$x][15][1], 'user_id'=>Auth::user()->id];
                $transfer=Transfer::create($transferD);
            }
        }


        return redirect('/transfer')->with('status','Import was completed succesfully');
    }

    public function importNewSingleSave(Request $request)
    {
        $input=$request->all();
        if(!isset($input['file'])){
            return redirect('/importTransfer')->with('status','An excel file was not uploaded as required');
        }

        foreach($request->file('file') as $file)
        {    
        $rows = Excel::toArray(new TransferImport, $file);
        $name=explode(' ', $rows[0][7][1]);
        $customerD=array();
        $customerD=['first_name'=>$name['0']?? 'Unknown','middle_name'=>$name['1']?? '', 'last_name'=>$name['2']?? '', 'comment'=>'Auto generated from excel import','user_id'=>Auth::user()->id,'kyc_user'=>Auth::user()->id, 'last_kyc'=>date('Y-m-d'), 'email'=>$rows[0][12][1], 'phone'=>$rows[0][11][1], 'address'=>$rows[0][10][1]];
        $customer=Customer::create($customerD);
/*        dd($rows);*/
        for($x=0;$x<count($rows); $x++){

            $transferD=array();
            if(stripos($rows[$x][3][1], 'mg')!==false){
                dd('here');
                $transferProvider=TransferProvider::where('name','like','%Money Gram%')->first();
               $input['transfer_provider_id']=$transferProvider->id; 
            }
            elseif(stripos($rows[$x][3][1], 'wu')!==false){
                $transferProvider=TransferProvider::where('name','like','%Western Union%')->first();
               $input['transfer_provider_id'] =$transferProvider->id;
            }
            else{
               $input['transfer_provider_id'] =null;
            }
            
            if($input['transfer_provider_id'] ==null){
               dd("kindly check the document formatting before upload. Ensure you are using the prefix MG or WU on the transaction number.");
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

            if(stripos($rows[$x][4][1], 'send')!==false){
               $input['type']='Sending Funds'; 
               $input['amount']=(int)preg_replace('/[^0-9.]+/', '', $rows[$x][5][1]);
               $input['sending_to_name']=$rows[$x][9][1];
            }
            elseif(stripos($rows[$x][4][1], 'receiv')!==false){
               $input['type']='Receiving Funds'; 
               $input['amount']=(int)preg_replace('/[^0-9.]+/', '', $rows[$x][6][1]);
               $input['receiving_from_name']=$rows[$x][8][1];
            }
            else{
               $input['type'] ='Not set';
            }

            $input['date'] = Carbon::createFromFormat('d/m/Y',$rows[$x][2][1])->format('Y-m-d');
            $transferD=['branch_id'=>$input['branch_id'], 'customer_id'=>$customer->id, 'transfer_provider_id'=>$input['transfer_provider_id'], 'number'=>$rows[$x][3][1], 'type'=>$input['type'], 
                'amount'=>$input['amount'], 'date'=>$input['date'], 'time'=>'00:00:00', 'sending_to_name'=> $input['sending_to_name']??'','receiving_from_name'=>$input['receiving_from_name']??'', 'source_of_funds'=>$rows[$x][14][1], 'purpose_of_transfer'=>$rows[$x][15][1], 'occupation'=>$rows[$x][13][1], 'relationship'=>$rows[$x][16][1], 'comments'=>$rows[$x][25][1], 'user_id'=>Auth::user()->id,  'length_of_relationship'=>$rows[$x][18][1], 'last_physical_meet'=>$rows[$x][19][1], 'inlaw_relative_name'=>$rows[$x][20][1], 'frequent_send_receive_reason'=>$rows[$x][23][1], 'compliance_comments'=>$rows[$x][26][1]];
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
        'transfer_provider_id'=> 'required',
        'type'=> 'required',
        'date'=> 'required',
        'time'=> 'required',
        ]);
        
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        
        // Generate reference number if not provided
        if (!isset($input['reference_number']) || empty($input['reference_number'])) {
            // Generate a unique reference number that fits in int(11) range
            // Simple approach: Random number in safe range with timestamp component
            $baseNumber = rand(100000000, 999999999); // 9-digit random (fits in int(11))
            $timeComponent = time() % 1000; // Last 3 digits of timestamp for uniqueness
            $input['reference_number'] = $baseNumber + $timeComponent;
        }
        
        // Set face_amount to amount if not provided
        if (!isset($input['face_amount']) || empty($input['face_amount'])) {
            $input['face_amount'] = $input['amount'] ?? 0;
        }
        
        $file=$request->file('supporting_evidence');
        if(isset($file)){
                $input['supporting_evidence']= 'uploads/'.$request->file('supporting_evidence')->store('uploads');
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
        $transferProviders=TransferProvider::all();
        return view('transfer.edit', compact('transfer','customer','branches','transferProviders'));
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
        'transfer_provider_id'=> 'required',
        'number'=> 'required',
        'type'=> 'required',
        'amount'=> 'required',
        'date'=> 'required',
        'time'=> 'required',
        ]);
        
        $input=$request->all();
        $input['user_id']=Auth::user()->id;

        // Generate reference number if not provided
        if (!isset($input['reference_number']) || empty($input['reference_number'])) {
            // Generate a unique reference number that fits in int(11) range
            // Simple approach: Random number in safe range with timestamp component
            $baseNumber = rand(100000000, 999999999); // 9-digit random (fits in int(11))
            $timeComponent = time() % 1000; // Last 3 digits of timestamp for uniqueness
            $input['reference_number'] = $baseNumber + $timeComponent;
        }
        
        // Set face_amount to amount if not provided
        if (!isset($input['face_amount']) || empty($input['face_amount'])) {
            $input['face_amount'] = $input['amount'] ?? 0;
        }

        $file=$request->file('supporting_evidence');
        if(isset($file)){
                $input['supporting_evidence']= 'uploads/'.$request->file('supporting_evidence')->store('uploads');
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

    public function uploadDocument(Request $request, $id)
    {
        $validatedData = $request->validate([
            'supporting_evidence' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240', // 10MB max
        ]);

        $transfer = Transfer::findOrFail($id);
        
        // Check if user can upload documents (either has edit permission or is the creator)
        if (Gate::denies('edit_transaction', Auth()->user()) && $transfer->user_id !== Auth::user()->id) {
            return redirect()->back()->with('error', 'You do not have permission to upload documents for this transfer.');
        }

        $file = $request->file('supporting_evidence');
        if ($file) {
            $filePath = 'uploads/' . $file->store('uploads');
            $transfer->update(['supporting_evidence' => $filePath]);
            
            return redirect()->back()->with('success', 'Supporting document uploaded successfully!');
        }

        return redirect()->back()->with('error', 'Failed to upload document. Please try again.');
    }

    public function downloadFile(){

        $file = public_path()."/sampleData/transfer-sample.xlsx";
        $headers = array('Content-Type: application/xlsx',);
        return Response::download($file, 'transfer-sample.xlsx',$headers);
    }

}
