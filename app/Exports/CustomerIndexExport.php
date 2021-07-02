<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Auth;

class CustomerIndexExport implements FromView, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
     use Exportable;

    public function __construct()
    {
    }

    public function view(): View
    {
		$customers=Customer::orderBy('created_at','desc')->get();
        return view('customer.indexExcel', [
            'customers' => $customers
        ]);
    }
}
