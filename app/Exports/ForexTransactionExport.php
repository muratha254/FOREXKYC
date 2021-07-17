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
    // private $month;
    // private $date;
    // public function __construct(int $month, int $date){
    //     $this->date = $date;
    //     $this->month = $month;
    // }
   
    // public function __construct($data){
    //     $this->data = $data;
    //     // dd($this->data); 
    // }

    public function view(): View
{
    //dd($this->data);   


    
    return view('customer.forexTransactionExcel', [
            'forexes' => Forex::all()
        ]);
}


    // public function __construct(string $id)
    // {
    //     $this->id = $id;
    // }

    // public function view(): View
    // {

    //     $forex=Forex::find($this->id);
    //     return view('customer.forexTransactionExcel', [
    //         'forex' => $forex
    //     ]);
    // }
   
}


