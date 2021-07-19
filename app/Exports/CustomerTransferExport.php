<?php

namespace App\Exports;

use App\Models\Transfer;
use App\Exports\TransferExport;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;



class CustomerTransferExport  implements ShouldAutoSize, WithMultipleSheets
{
    /**
    * @return \Illuminate\Support\Collection
    */
     public function __construct(string $id)
    {
        $this->id = $id;
    }
     public function sheets(): array{
         $transfers = Transfer::where('customer_id','=',$this->id)->get();
        $sheets = [];
        foreach($transfers as $transfer){
            $sheets[] = new TransferExport($transfer->id);
        }
        return $sheets;
    }
   
}

