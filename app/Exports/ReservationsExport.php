<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ReservationsExport implements FromView
{
    public function __construct(public $reservations) {}

    public function view(): View
    {
        return view('exports.reservations-excel', [
            'reservations' => $this->reservations,
        ]);
    }
}
