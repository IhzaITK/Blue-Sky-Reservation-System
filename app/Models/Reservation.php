<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Menu;
use App\Models\Payment;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    use HasFactory;

    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'customer_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'date',
        'time',
        'people_count',
        'menu_items',
        'status',
        'payment_id',
    ];

    protected $casts = [
        'menu_items' => 'array',
    ];


    protected static function booted(): void
    {
        static::creating(function ($reservation) {
            if (auth()->check() && auth()->user()->restaurant_id && !$reservation->restaurant_id) {
                $reservation->restaurant_id = auth()->user()->restaurant_id;
            }
        });

        static::created(function ($reservation) {
            if (!app()->runningInConsole() && auth()->check()) {
                Notification::make()
                    ->title('New Reservation')
                    ->body("New reservation from {$reservation->customer_name} at {$reservation->restaurant->name}")
                    ->success()
                    ->sendToDatabase(auth()->user());
            }

            $reservation->createOrUpdateOrderFromMenuItems();
        });

        static::updated(function ($reservation) {
            if ($reservation->wasRecentlyCreated) return;

            $original = $reservation->getOriginal('menu_items') ?? [];
            $current = $reservation->menu_items ?? [];

            if ($original != $current) {
                $reservation->createOrUpdateOrderFromMenuItems();
            }
        });
    }

    public function createOrUpdateOrderFromMenuItems(): void
    {
        $order = $this->order()->firstOrNew();
        $order->reservation_id = $this->id;
        $order->save();

        $order->details()->delete();

        $total = 0;
        foreach ($this->menu_items ?? [] as $item) {
            if (!isset($item['menu_id'])) continue;
            $menu = Menu::find($item['menu_id']);
            if (!$menu) continue;

            $qty = $item['quantity'] ?? 1;
            $price = $menu->price;
            $lineTotal = $price * $qty;

            $order->details()->create([
                'menu_id' => $menu->id,
                'quantity' => $qty,
                'price' => $price,
                'total_price' => $lineTotal,
            ]);

            $total += $lineTotal;
        }

        $order->total_price = $total;
        $order->save();
    }


    /** Relationships */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function order()
    {
        return $this->hasOne(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }


    
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function markPaid(): void
    {
        $this->status = 'confirmed';
        $this->save();
    }

    public function markCancelled(): void
    {
        $this->status = 'cancelled';
        $this->save();
    }

    public function reservation()
    {
        return $this->belongsTo(\App\Models\Reservation::class);
    }

    public function details()
    {
        return $this->hasMany(\App\Models\OrderDetail::class);
    }
    
    

}
