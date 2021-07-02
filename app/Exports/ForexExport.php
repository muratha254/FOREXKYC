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
use Auth;

class ForexExport implements FromView, ShouldAutoSize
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

		$forex=Forex::find($this->id);
        return view('forex.excel', [
            'forex' => $forex
        ]);
    }
}
