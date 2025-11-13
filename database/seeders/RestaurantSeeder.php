<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Menu;

class RestaurantSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name'=>'Resto A','description'=>'Resto A desc'],
            ['name'=>'Resto B','description'=>'Resto B desc'],
            ['name'=>'Resto C','description'=>'Resto C desc'],
        ];

        foreach ($data as $d) {
            $r = Restaurant::create($d);
            Menu::create(['restaurant_id'=>$r->id,'name'=>'Nasi Goreng','description'=>'Sedap','price'=>25000]);
            Menu::create(['restaurant_id'=>$r->id,'name'=>'Es Teh','description'=>'Dingin','price'=>5000]);
        }
    }
}
