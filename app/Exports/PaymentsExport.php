<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PaymentsExport implements FromView
{
    public function __construct(public $payments) {}

    public function view(): View
    {
        return view('exports.payments-excel', [
            'payments' => $this->payments,
        ]);
    }
}
