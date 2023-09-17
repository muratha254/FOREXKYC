<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Forex;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalCustomers=Customer::count();
        $newCustomersToday=Customer::where('created_at','>',date('Y-m-d 00:00:00'))->count();
        $newCustomersWeek=Customer::where('created_at','>',date('Y-m-d 00:00:00', strtotime('sunday this week')))->count();
        $newCustomersMonth=Customer::where('created_at','>',date('Y-m-1 00:00:00'))->count();
        $forexesBuyingByBranch=Forex::select('branches.name', DB::raw('SUM(from_amount) as amount'), DB::raw('COUNT(forexes.id) as count'))->join('branches','branches.id','forexes.branch_id')->where('forexes.type','=','Buying')->groupBy('branches.name')->get();
        $forexesSellingByBranch=Forex::select('branches.name', DB::raw('SUM(to_amount) as amount'), DB::raw('COUNT(forexes.id) as count'))->join('branches','branches.id','forexes.branch_id')->where('forexes.type','=','Selling')->groupBy('branches.name')->get();

        $transfersWUSending=Transfer::where('transfer_provider_id','=','3')->where('type','=','Sending Funds')->sum('amount');
        $transfersWUReceiving=Transfer::where('transfer_provider_id','=','3')->where('type','=','Receiving Funds')->sum('amount');
        $transfersMGSending=Transfer::where('transfer_provider_id','=','2')->where('type','=','Sending Funds')->sum('amount');
        $transfersMGReceiving=Transfer::where('transfer_provider_id','=','2')->where('type','=','Receiving Funds')->sum('amount');
        $transfersRIASending=Transfer::where('transfer_provider_id','=','4')->where('type','=','Sending Funds')->sum('amount');
        $transfersRIAReceiving=Transfer::where('transfer_provider_id','=','4')->where('type','=','Receiving Funds')->sum('amount');
        $transfersWRSending=Transfer::where('transfer_provider_id','=','5')->where('type','=','Sending Funds')->sum('amount');
        $transfersWRReceiving=Transfer::where('transfer_provider_id','=','5')->where('type','=','Receiving Funds')->sum('amount');


        $transfersWUSendingGroup=Transfer::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(amount) as amount'))->where('transfer_provider_id','=','3')->where('type','=','Sending Funds')->groupBy('monthNum')->get();
        $transfersWUReceivingGroup=Transfer::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(amount) as amount'))->where('transfer_provider_id','=','3')->where('type','=','Receiving Funds')->groupBy('monthNum')->get();
        $transfersMGSendingGroup=Transfer::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(amount) as amount'))->where('transfer_provider_id','=','2')->where('type','=','Sending Funds')->groupBy('monthNum')->get();
        $transfersMGReceivingGroup=Transfer::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(amount) as amount'))->where('transfer_provider_id','=','2')->where('type','=','Receiving Funds')->groupBy('monthNum')->get();
        $transfersRIASendingGroup=Transfer::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(amount) as amount'))->where('transfer_provider_id','=','4')->where('type','=','Sending Funds')->groupBy('monthNum')->get();
        $transfersRIAReceivingGroup=Transfer::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(amount) as amount'))->where('transfer_provider_id','=','4')->where('type','=','Receiving Funds')->groupBy('monthNum')->get();
        $transfersWRSendingGroup=Transfer::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(amount) as amount'))->where('transfer_provider_id','=','5')->where('type','=','Sending Funds')->groupBy('monthNum')->get();
        $transfersWRReceivingGroup=Transfer::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(amount) as amount'))->where('transfer_provider_id','=','5')->where('type','=','Receiving Funds')->groupBy('monthNum')->get();


        $forexesBuyingGroup=Forex::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(from_amount) as amount'))->where('forexes.type','=','Buying')->groupBy('monthNum')->get();
        $forexesSellingGroup=Forex::select(DB::raw('MONTH(created_at) as monthNum'), DB::raw('SUM(to_amount) as amount'))->where('forexes.type','=','Selling')->groupBy('monthNum')->get();

        return view('home',compact('totalCustomers', 'newCustomersToday', 'newCustomersWeek', 'newCustomersMonth', 'forexesBuyingByBranch', 'forexesSellingByBranch', 'transfersWUSending', 'transfersWUReceiving', 'transfersMGSending', 'transfersMGReceiving','transfersRIASending', 'transfersRIAReceiving','transfersWRSending', 'transfersWRReceiving', 'transfersWUSendingGroup', 'transfersWUReceivingGroup', 'transfersMGSendingGroup', 'transfersMGReceivingGroup','transfersRIASendingGroup', 'transfersRIAReceivingGroup','transfersWRSendingGroup', 'transfersWRReceivingGroup', 'forexesBuyingGroup', 'forexesSellingGroup'));
    }


    public function docs()
    {
    return view('docs');
    }

}
