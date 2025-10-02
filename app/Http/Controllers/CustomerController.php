<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\IDDocument;
use Illuminate\Support\Facades\Validator;
use Auth;
use App\Exports\CustomerIndexExport;
use Illuminate\Support\Facades\Gate;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //

        $customers=Customer::orderBy('created_at','desc')->paginate(20);
        return view('customer.index', compact('customers'));
    }

     public function indexExcel()
    {
        return (new CustomerIndexExport())->download('Customers export report.xlsx');
    }

    public function customerPicture($id){
        $customer=Customer::find($id);
        return view('customer.customerPicture', compact('customer'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        if (Gate::denies('create_customer', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        return view('customer.create');
    }

    public function search(Request $request)
    {
        $input=$request->all();
        $term=$input['query'];

    if($input['type']=='Name'){
        $customers=Customer::select('customers.*')
                    ->Where(DB::raw("CONCAT(customers.first_name,' ',customers.last_name)"),'LIKE','%'.$term.'%')
                    ->paginate(20);
    }
    elseif($input['type']=='Phone'){
        $customers=Customer::select('customers.*')
                ->where('phone','LIKE','%'.$term.'%')
                ->paginate(20);
    }
    elseif($input['type']=='Email'){
        $customers=Customer::select('customers.*')
                ->where('email','LIKE','%'.$term.'%')
                ->paginate(20);
    }
    elseif($input['type']=='ID Number'){
        $customers=Customer::select('customers.*')
                ->leftJoin('id_documents','customers.id','id_documents.customer_id')
                ->where('id_documents.number','LIKE','%'.$term.'%')
                ->paginate(20);
    }
        
        return view('customer.search', compact('customers','input'));

    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  StoreCustomer  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        // Custom validation logic for file requirement
        $rules = [
            'first_name'=> 'required',
            'last_name'=> 'required',
            'phone'=> 'required|unique:customers',
            'occupation'=> 'required',
            'type'=> 'required',
            'number'=> 'unique:id_documents',
            'file'=> 'mimes:jpeg,bmp,png,pdf'
        ];

        // If ID number is provided, file scan is required
        if ($request->filled('number')) {
            $rules['file'] = 'required|mimes:jpeg,bmp,png,pdf|max:10240'; // 10MB max
        }

        $validatedData = $request->validate($rules);

        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $input['kyc_user']=Auth::user()->id;
        $input['last_kyc']=date('Y-m-d');
        $customer=Customer::create($input);

        // Handle file upload and ID document creation
        $file = $request->file('file');
        if(isset($file) && $file->isValid()){
            $input['scan'] = 'uploads/' . $file->store('uploads');
        }
        
        // Create ID document if number is provided
        if(isset($input['number']) && !empty($input['number'])){
            $input['customer_id'] = $customer->id;
            $idDocument = IDDocument::create($input);
        }

        return redirect('/customer/'.$customer->id);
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
        $customer=Customer::findorfail($id);

        $to = \Carbon\Carbon::createFromFormat('Y-m-d', $customer->last_kyc);
        $from = \Carbon\Carbon::createFromFormat('Y-m-d', date('Y-m-d'));
        $diff_in_days = $to->diffInDays($from);

        if($customer->kyc_user != Auth::user()->id && Auth::user()->is_admin !=1){
            return redirect('/customer/'.$customer->id.'/kyc')->with('status','Please perform a KYC on the customer');
        }
        elseif($customer->kyc_user == Auth::user()->id && $diff_in_days >=1 && Auth::user()->is_admin !=1){
             return redirect('/customer/'.$customer->id.'/kyc')->with('status','Please perform a KYC on the customer');
        }
        else{
            return view('customer.show', compact('customer'));
        }
    }

    public function kyc($id){
        $customer=Customer::findorfail($id);
        $inputs=collect(['email', 'phone', 'occupation','id_number'])->random(2)->all();
        return view('customer.kyc', compact('customer','inputs'));
    }

    public function idDocument($id){
        $customer=Customer::findorfail($id);
        return view('customer.idDocument', compact('customer'));
    }

    

    public function saveKyc(Request $request, $id){
        $input=$request->all();
        $customer=Customer::findorfail($id);
        if(isset($input['email']) && $input['email'] != $customer->email){
            return redirect('/customer/'.$customer->id.'/kyc')->with('status','KYC check failed. Wrong email value supplied. Please retry the KYC check.');
        }
        elseif(isset($input['phone']) && $input['phone'] != $customer->phone){
            return redirect('/customer/'.$customer->id.'/kyc')->with('status','KYC check failed. Wrong phone value supplied. Please retry the KYC check.');
        }
        elseif(isset($input['occupation']) && $input['occupation'] != $customer->occupation){
            return redirect('/customer/'.$customer->id.'/kyc')->with('status','KYC check failed. Wrong occupation value supplied. Please retry the KYC check.');
        }
        elseif(isset($input['id_number']) && $input['id_number'] != $customer->idDocument->number){
            return redirect('/customer/'.$customer->id.'/kyc')->with('status','KYC check failed. Wrong id number value supplied. Please retry the KYC check.');
        }

        $customerD=['last_kyc'=>date('Y-m-d'), 'kyc_user'=>Auth::user()->id,'kyc_status'=>'Passed'];
        $customer->update($customerD);
        return redirect('/customer/'.$customer->id)->with('status','KYC was successful.');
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
        if (Gate::denies('edit_customer', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        $customer=Customer::findorfail($id);
        return view('customer.edit', compact('customer'));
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
            'first_name'=> 'required',
            'last_name'=> 'required',
        ]);
        $input=$request->all();
        $input['user_id']=Auth::user()->id;
        $customer=Customer::findorfail($id);
        $customer->update($input);
        return redirect('/customer/'.$customer->id)->with('status','Customer was updated successfully');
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
        if (Gate::denies('delete_customer', Auth()->user())) {
            return redirect('/home')->with('status','You do not have sufficient permissions to perform this action');
        }
        $customer=Customer::findorfail($id);
        $customer->delete();
        return redirect('/customer')->with('status','Customer was deleted successfully');
    }
  
}
