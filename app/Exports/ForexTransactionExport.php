<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;

use App\Models\Forex;
use App\Exports\ForexExport;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;


class ForexTransactionExport implements ShouldAutoSize, WithMultipleSheets
{
    /**
    * @return \Illuminate\Support\Collection
    */
  
  public function __construct(string $id)
    {
        $this->id = $id;
    }

    public function sheets(): array{
         $forexes = Forex::where('customer_id','=',$this->id)->get();
        $sheets = [];
        foreach($forexes as $forex){
            $sheets[] = new ForexExport($forex->id);
        }
        return $sheets;
    }

   
}


