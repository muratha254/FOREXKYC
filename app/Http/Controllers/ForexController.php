<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Forex;
use App\Models\Customer;
use App\Models\Branch;
use App\Models\Currency;
use Dompdf\Dompdf;
use App\Exports\ForexExport;
use App\Exports\ForexIndexExport;
use App\Exports\ForexTransactionExport;
use Maatwebsite\Excel\Facades\Excel;
use Auth;
use Illuminate\Support\Facades\Gate;


class ForexController extends Controller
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
        $date=array();
        $startDate=date('Y-m-01');
        $startTime=date('00:00:00');
        $endDate=date('Y-m-t');
        $endTime=date('23:59:59');
        return redirect('/forex/filtered/'.$startDate.'/'.$startTime.'/'.$endDate.'/'.$endTime.'/'.$branch_id.'/'.$type);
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
        return redirect('/forex/filtered/'.$startDate.'/'.$startTime.'/'.$endDate.'/'.$endTime.'/'.$branch_id.'/'.$type);
    }

    public function filtered($startDate, $startTime, $endDate, $endTime,$branch_id,$type){
        
        $filters=array();
        $filters['branch_id']=$branch_id;
        $filters['type']=$type;
        $date=array();
        $date['startDate']=$startDate;
        $date['startTime']=$startTime;
        $date['endDate']=$endDate;
        $date['endTime']=$endTime;
        $query=$this->generateQuery($startDate, $startTime, $endDate, $endTime,$branch_id,$type);
        $forexes=$query->paginate(20);
        $clonedQuery = clone $query;
        $totalBuying=$clonedQuery->where('type','=','Buying')->sum('from_amount');
        $clonedQuery2 = clone $query;
        $totalSelling=$clonedQuery2->where('type','=','Selling')->sum('to_amount');
        $branches=Branch::all();
        
        return view('forex.index', compact('forexes','branches','filters','date','totalBuying','totalSelling'));
    }

    public function indexExcel($startDate, $startTime, $endDate, $endTime,$branch_id,$type)
    {
        if (Gate::denies('generate_excel_reports', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        
        return (new ForexIndexExport($startDate, $startTime, $endDate, $endTime,$branch_id,$type))->download('Forex transactions export report.xlsx');
    }
    public function generateQuery($startDate, $startTime, $endDate, $endTime,$branch_id,$type){
        
        $startTimeStamp=$startDate.' '.$startTime;
        $endTimeStamp=$endDate.' '.$endTime;
        if($branch_id=='All'){ $branch_id = false; }
        if($type=='All'){ $type = false; }

        $query=Forex::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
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
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->orderBy('created_at','desc');
        return $query;
    }


    public function pdf($id)
    {
        $forex=Forex::findOrFail($id);
        $html = view('forex.pdf', compact('forex'))->render();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'potrait');
        $dompdf->set_paper(array(0,0,204,530));
        $dompdf->render();
        $dompdf->stream('Forex -  '.$forex->id, array("Attachment" => false));
    }

    public function excel($id)
    {
        $forex=Forex::find($id);
        return (new ForexExport($id))->download('Forex-'.$id.' -'.$forex->customer->name.'-'.$forex->date.'.xlsx');
    }

    //   public function import()
    // {
    //     $branches=Branch::all();
    //     return view('forex.import',compact('branches'));
    // } 
    // upload forex transaction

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
                $customerD=['first_name'=>$name['0']?? 'Unknown', 'last_name'=>$name['1']?? 'Unknown', 'comment'=>'Auto generated from excel import','user_id'=>Auth::user()->id,'kyc_user'=>Auth::user()->id, 'last_kyc'=>date('Y-m-d')];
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
                $transferD=['branch_id'=>$input['branch_id'], 'customer_id'=>$customer->id, 'transfer_provider'=>'Western Union', 'number'=>$row[7], 'type'=>$input['type'], 'amount'=>$row[18], 'date'=>$input['date'], 'time'=>date('H:i:s'), 'sending_to_address'=>$row[7], 'receiving_from_address'=>$row[8],'sending_to_name'=>$row[7],'receiving_from_name'=>$row[8],'comments'=>'Auto generated from excel import', 'user_id'=>Auth::user()->id];
                $transfer=Transfer::create($transferD);

            }
            $x++;
          }

        return redirect('/transfer')->with('status','Import was completed succesfully');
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
        $currencies=Currency::all();
        return view('forex.create',compact('customer','branches','currencies'));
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
        'date'=> 'required',
        'time'=> 'required',
        'from_currency'=> 'required',
        'from_amount'=> 'required',
        'to_currency'=> 'required',
        'to_amount'=> 'required',
        ]);
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $forex=Forex::create($input);
        
        return redirect('/forex/'.$forex->id);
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
        $forex=Forex::findorfail($id);
        
        return view('forex.show', compact('forex'));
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
        $forex=Forex::findorfail($id);
        $customer=Customer::find($id);
        $branches=Branch::all();
        $currencies=Currency::all();
        return view('forex.edit', compact('forex','customer','branches','currencies'));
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
        'date'=> 'required',
        'time'=> 'required',
        'from_currency'=> 'required',
        'from_amount'=> 'required',
        'to_currency'=> 'required',
        'to_amount'=> 'required',
        ]);
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $forex=Forex::findorfail($id);
        $forex->update($input);
        
        return redirect('/forex/'.$forex->id)->with('status','Forex was updated successfully');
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
        $forex=Forex::findorfail($id);
        $forex->delete();
        return redirect('/forex')->with('status','Forex was deleted successfully');
    }
  
   public function fileExport(){
     return Excel::download(new ForexTransactionExport, 'Forex Transaction.xlsx');
      
        }

    // public function fileExport($id)
    //     {
    //         $forex=Forex::find($id); 
    //         return (new ForexExport($id))->download('Forex-'.$id.' -'.$forex->customer->name.'-'.$forex->date.'.xlsx');
    //     }
}


