<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;
use  Illuminate\Database\Eloquent\Collection;

use App\Models\Transfer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Auth;

class TransferIndexExport implements FromView, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
     use Exportable;

    public function __construct( Collection $transfers, string $title, string $type)
    {
        $this->transfers=$transfers;
        $this->title=$title;
        $this->type=$type;
    }

    public function view(): View
    {

        return view('transfer.indexExcel', [
            'transfers' => $this->transfers,
            'type'=>$this->type,
        ]);
    }
    public function title(): string
    {
        return $this->title;
    }
}
