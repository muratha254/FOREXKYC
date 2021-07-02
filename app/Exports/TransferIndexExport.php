<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;

use App\Models\Transfer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Auth;

class TransferIndexExport implements FromView, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
     use Exportable;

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

    public function view(): View
    {

        $startTimeStamp=$this->startDate.' '.$this->startTime;
        $endTimeStamp=$this->endDate.' '.$this->endTime;
        if($this->branch_id=='All'){ $this->branch_id = false; }
        if($this->type=='All'){ $this->type = false; }
        if($this->provider=='All'){ $this->provider = false; }

        $transfers=Transfer::whereBetween('created_at', [$startTimeStamp, $endTimeStamp])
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
                ->orderBy('created_at','desc')
                ->whereIn('branch_id', explode(',', Auth::user()->permission->branches))
                ->get();

        return view('transfer.indexExcel', [
            'transfers' => $transfers
        ]);
    }
}
