<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use App\Models\Promotion; // 👈 add this line


class SushiController extends Controller
{
    public function sushiTen()
    {
        // Only show menus from restaurant ID 2 (Garden)
        $menus = Menu::where('restaurant_id', 3)
            ->orderBy('category')
            ->get();

            
        $promotion = Promotion::whereDate('end_date', '>=', now())
            ->inRandomOrder()
            ->first();
            
        $restaurant = 'SushiTen';
        $tagline = 'Japanese Restaurant';
        $heroImage = 'img/food2.jpg'; // change if needed

        return view('sushi', compact('menus', 'restaurant', 'tagline', 'heroImage', 'promotion'));
    }
}
