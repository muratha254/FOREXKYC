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

class TransferExport implements FromView, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
     use Exportable;

    public function __construct(string $id)
    {
        $this->id = $id;
    }

    public function view(): View
    {

		$transfer=Transfer::find($this->id);
        return view('transfer.excel', [
            'transfer' => $transfer
        ]);
    }
}
