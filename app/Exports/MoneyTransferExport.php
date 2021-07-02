<?php

namespace App\Exports;

use App\Transfer;
use Maatwebsite\Excel\Concerns\FromCollection;

class MoneyTransferExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Transfer::all();
    }
}
