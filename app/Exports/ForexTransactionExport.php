<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;

use App\Models\Forex;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;


class ForexTransactionExport implements FromView, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
   
    public function __construct($data){
        $this->data = $data;
        // dd($this->data); 
    }

    public function view(): View
{
    //dd($this->data);   
    return view('customer.forexTransactionExcel',$this->data);
}
   
}


