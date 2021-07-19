<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;

use App\Models\Forex;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Auth;

class ForexExport implements FromView, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
     use Exportable;

    public function __construct(string $id)
    {
        $this->id = $id;
        $this->forex=Forex::find($id);
    }

    public function view(): View
    {

		$forex=Forex::find($this->id);
        $this->forex=$forex;
        return view('forex.excel', [
            'forex' => $forex
        ]);
    }
    public function title(): string
    {
        return $this->forex->date;
    }
}
