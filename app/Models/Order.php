<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'total_price',
    ];

    public function details()
    {
        return $this->hasMany(\App\Models\OrderDetail::class, 'order_id');
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    // Automatically update total price when details change
    public static function boot()
    {
        parent::boot();

        static::saved(function ($order) {
            $order->updateTotalPrice();
        });

        static::created(function ($order) {
            $order->updateTotalPrice();
        });
    }

    public function updateTotalPrice()
    {
        $total = $this->details()->sum('total_price');
        $this->total_price = $total;
        $this->saveQuietly();
    }

    public function order()
    {
        return $this->hasOne(\App\Models\Order::class);
    }

    public function payment()
{
    return $this->belongsTo(Payment::class);
}

}
