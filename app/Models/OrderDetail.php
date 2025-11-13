<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_id',
        'quantity',
        'price',
        'total_price',
    ];

    public function order()
    {
        return $this->belongsTo(\App\Models\Order::class, 'order_id');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    // Automatically calculate totals
    public static function boot()
    {
        parent::boot();

        static::saving(function ($detail) {
            $menuPrice = $detail->menu?->price ?? $detail->price ?? 0;
            $detail->price = $menuPrice;
            $detail->total_price = $menuPrice * $detail->quantity;
        });

        static::saved(function ($detail) {
            if ($detail->order) {
                $detail->order->updateTotalPrice();
            }
        });
    }
}
