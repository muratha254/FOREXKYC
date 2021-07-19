<?php

namespace App\Exports;

use App\Models\Transfer;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Exports\TransferIndexExport;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Auth; 
use DB;
class TransferIndexExcelExport implements ShouldAutoSize, WithMultipleSheets
{
    /**
    * @return \Illuminate\Support\Collection
    */
     public function __construct( string $startDate,  string $startTime,  string $endDate,  string $endTime, string $branch_id, string $type, string $provider)
    {
        $this->startDate=$startDate;
        $this->startTime=$startTime;
        $this->endDate=$endDate;
        $this->endTime=$endTime;
        $this->branch_id=$branch_id;
        $this->type=$type;
        $this->provider=$provider;
    }



    public function sheets(): array{

        $startTimeStamp=$this->startDate.' '.$this->startTime;
        $endTimeStamp=$this->endDate.' '.$this->endTime;
        if($this->branch_id=='All'){ $this->branch_id = false; }
        if($this->type=='All'){ $this->type = false; }
        if($this->provider=='All'){ $this->provider = false; }

        $largeAmountReceive=Transfer::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($this->branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($this->type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($this->provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->where('type','=','Receiving Funds')
                ->orderBy('amount','desc')
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->get();

        $sheets = [];
        $sheets[] = new TransferIndexExport($largeAmountReceive, 'LARGE AMOUNT RECEIVE','receive');

        $transfers=Transfer::select(DB::raw('count(*) as count'),'customer_id')
                ->whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($this->branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($this->type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($this->provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->where('type','=','Receiving Funds')
                ->orderBy('created_at','desc')
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->groupBy('customer_id')
                ->get();
                $multipleA=array();
                $singleA=array();
                foreach($transfers as $transfer){
                    if($transfer->count>1){
                        $multipleA[]=$transfer->customer_id;
                    }
                    else{
                        $singleA[]=$transfer->customer_id;
                    }
                }
        $multipleReceive=Transfer::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($this->branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($this->type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($this->provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->where('type','=','Receiving Funds')
                ->orderBy('created_at','desc')
                ->whereIn('customer_id', $multipleA)
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->get();


        $sheets[] = new TransferIndexExport($multipleReceive,'MULTIPLE RECEIVE','receive','receive');

        $singleReceive=Transfer::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($this->branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($this->type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($this->provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->where('type','=','Receiving Funds')
                ->orderBy('created_at','desc')
                ->whereIn('customer_id', $singleA)
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->get();

        $sheets[] = new TransferIndexExport($singleReceive,'SINGLE RECEIVE','receive');

        $largeAmountSend=Transfer::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($this->branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($this->type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($this->provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->where('type','=','Sending Funds')
                ->orderBy('amount','desc')
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->get();



        $sheets[] = new TransferIndexExport($largeAmountSend,'LARGE AMOUNT SEND','send');

        $transfers=Transfer::select(DB::raw('count(*) as count'),'customer_id')
                ->whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($this->branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($this->type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($this->provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->where('type','=','Sending Funds')
                ->orderBy('created_at','desc')
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->groupBy('customer_id')
                ->get();
                $multipleA=array();
                $singleA=array();
                foreach($transfers as $transfer){
                    if($transfer->count>1){
                        $multipleA[]=$transfer->customer_id;
                    }
                    else{
                        $singleA[]=$transfer->customer_id;
                    }
                }
        $multipleSend=Transfer::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($this->branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($this->type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($this->provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->where('type','=','Sending Funds')
                ->orderBy('created_at','desc')
                ->whereIn('customer_id', $multipleA)
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->get();


        $sheets[] = new TransferIndexExport($multipleSend, 'MULTIPLE SEND','send');

        $singleSend=Transfer::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
                ->when($this->branch_id, function ($query, $branch_id) {
                    return $query->where('branch_id', '=', $branch_id);
                }, function ($query) {
                    return $query;
                })
                ->when($this->type, function ($query, $type) {
                    return $query->where('type', '=', $type);
                }, function ($query) {
                    return $query;
                })
                ->when($this->provider, function ($query, $provider) {
                    return $query->where('transfer_provider', '=', $provider);
                }, function ($query) {
                    return $query;
                })
                ->where('type','=','Sending Funds')
                ->orderBy('created_at','desc')
                ->whereIn('customer_id', $singleA)
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->get();
                
        $sheets[] = new TransferIndexExport($singleSend,'SINGLE SEND','send');
        return $sheets;
    }

}


