<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;

use App\Models\Transfer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\FromView;
use Auth;

class TransferExport implements FromView, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
     use Exportable;
    public function __construct(string $id)
    {
        $this->id = $id;
        $this->transfer=Transfer::find($id);
    }

    public function view(): View
    {

		$transfer=Transfer::find($this->id);
          $this->transfer=$transfer;
        return view('transfer.excel', [
            'transfer' => $transfer
        ]);
    }
     public function title(): string
    {
       
         return $this->transfer->date;
    }
}
