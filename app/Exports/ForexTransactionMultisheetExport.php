<?php

namespace App\Exports;

use App\Model\Forex;
use Maatwebsite\Excel\Concerns\FromCollection;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ForexTransactionMultisheetExport implements WithMultipleSheets
{
    /**
    * @return \Illuminate\Support\Collection
    */ 
    private $month;


    public function __construct( int $date){
        $this->date = $date;

    }

    public function sheets(): array{
        $sheets = [];
        for ($date = 1; $date <= 30; $date ){
            $sheets[] = new ForexTransactionExport($this->month, $month);
        }
        return $sheets;
    }
   
}
