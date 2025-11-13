<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $promotions = Promotion::whereDate('end_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->get();

        return view('event', compact('promotions'));
    }
}
