<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Promotion; // 👈 add this line
use Illuminate\Http\Request;

class GardenController extends Controller
{
    public function gardenRestaurant()
    {
        // ✅ Get all Garden menus
        $menus = Menu::where('restaurant_id', 2)
            ->orderBy('category')
            ->get();

        // ✅ Get one random active or upcoming promotion
        $promotion = Promotion::whereDate('end_date', '>=', now())
            ->inRandomOrder()
            ->first();

        // ✅ Existing page data
        $restaurant = 'Garden Restaurant';
        $tagline = 'Mix Of Indonesian and International Restaurant';
        $heroImage = 'img/garden.jpg';

        // ✅ Pass $promotion to the view (added variable)
        return view('garden', compact('menus', 'restaurant', 'tagline', 'heroImage', 'promotion'));
    }
}
