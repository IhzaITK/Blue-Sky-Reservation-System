<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;

class FinishController extends Controller
{
    public function index()
    {
        return view('payment/finish');
    }
}
