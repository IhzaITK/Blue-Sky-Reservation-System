<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Promotion; // 👈 add this line
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GoldenController extends Controller
{
    public function goldenPalace()
    {
        $menus = Menu::where('restaurant_id', 1)
            ->orderBy('category')
            ->get();

        $promotion = Promotion::whereDate('end_date', '>=', now())
            ->inRandomOrder()
            ->first();

        $restaurant = 'Golden Palace';
        $tagline = 'Chinese Restaurant';
        $heroImage = 'img/golden.jpg';

        return view('golden', compact('menus', 'restaurant', 'tagline', 'heroImage', 'promotion'));
    }

}
