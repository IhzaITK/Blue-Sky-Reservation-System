<?php

namespace App\Http\Controllers;

use App\Mail\ReservationCreatedMail;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\User;
use App\Notifications\ReservationCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Midtrans\Snap;

class ReservationController extends Controller
{
    /**
     * Show reservation form (frontend)
     */
    public function showForm()
    {
        $restaurants = Restaurant::all();
        return view('reservation', compact('restaurants'));
    }

    /**
     * Handle backend (Filament) reservation form
     */
    public function submitForm(Request $request)
    {
        \Log::info('submitForm() called');
        $request->validate([
            'restaurant' => 'required|string',
            'datepicker_field' => 'required|date',
            'timepicker-24-hr' => 'required|string',
            'people' => 'required|integer|min:1',
            'name_reserve' => 'required|string',
            'email_reserve' => 'nullable|email',
            'telephone_reserve' => 'nullable|string',
        ]);

        // ✅ Make sure email is not null or empty
        $email = $request->email_reserve ?? 'guest-' . uniqid() . '@noemail.com';

        // ✅ Find or create customer
        $customer = Customer::Create([
            'name' => $request->name_reserve,
            'email' => $request->email_reserve,
            'phone' => $request->telephone_reserve,
        ]);


        // ✅ Find restaurant by name
        $restaurant = Restaurant::where('name', $request->restaurant)->first();

        // ✅ Create reservation with customer_id
        Reservation::create([
            'restaurant_id' => $restaurant->id ?? null,
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->phone,
            'date' => $request->datepicker_field,
            'time' => $request->{'timepicker-24-hr'},
            'people_count' => $request->people,
            'status' => 'pending',
        ]);
        

        return redirect()->back()->with('success', 'Your reservation has been submitted successfully!');
        
    }

    /**
     * Handle frontend reservation form (customer side)
     */
    public function store(Request $request)
    {
        \Log::info('store() called');

        try {
            $validated = $request->validate([
                'restaurant_id' => 'required|exists:restaurants,id',
                'customer_name' => 'required|string|max:255',
                'customer_email' => 'nullable|email',
                'customer_phone' => 'nullable|string|max:255',
                'date' => 'required|date',
                'time' => 'required',
                'people_count' => 'required|integer|min:1',
                'menu_items' => 'nullable|array',
            ]);

            // ✅ 1️⃣ Handle Customer — ensure only one record per email
            $customer = Customer::Create([
                    'email' => $validated['customer_email'],
                    'name' => $validated['customer_name'],
                    'phone' => $validated['customer_phone'] ?? null,
                ]
            );

            // ✅ 2️⃣ Create Reservation separately
            $reservation = Reservation::create([
                'restaurant_id'   => $validated['restaurant_id'],
                'customer_id'     => $customer->id,
                'customer_name'   => $customer->name,
                'customer_email'  => $customer->email,
                'customer_phone'  => $customer->phone,
                'date'            => $validated['date'],
                'time'            => $validated['time'],
                'people_count'    => $validated['people_count'],
                'menu_items'      => $validated['menu_items'] ?? [],
                'status'          => 'pending',
            ]);
            
            $recipients = User::role(['admin', 'staff'])->get();

            foreach ($recipients as $user) {
                $notification = new ReservationCreatedNotification($reservation);
                $user->notify($notification);
                $notification->sendToFilament($user);
            }
    


            // ✅ 3️⃣ Calculate total price
            $grossAmount = 0;
            if (!empty($validated['menu_items'])) {
                foreach ($validated['menu_items'] as $item) {
                    $menuId = $item['id'] ?? $item['menu_id'] ?? (is_numeric($item) ? $item : null);
                    if (!$menuId) continue;

                    $menu = Menu::find($menuId);
                    if ($menu) {
                        $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 1;
                        $grossAmount += $menu->price * $quantity;
                    }
                }
            }

            if ($grossAmount <= 0) {
                $grossAmount = 10000; // fallback minimum
            }

            // ✅ 4️⃣ Create order
            $order = $reservation->order()->create([
                'total_price' => $grossAmount,
            ]);

            // ✅ 5️⃣ Setup Midtrans
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = false;
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $orderId = 'RES-' . $reservation->id . '-' . time();

            // ✅ 6️⃣ Create payment
            $payment = Payment::create([
                'reservation_id' => $reservation->id,
                'midtrans_order_id' => $orderId,
                'amount' => $grossAmount,
                'status' => 'pending',
            ]);

            $payload = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => [
                    'name' => $reservation->customer_name,
                    'email' => $reservation->customer_email,
                    'phone' => $reservation->customer_phone,
                ],
            ];

            // ✅ 7️⃣ Generate Snap Token
            $snapToken = Snap::getSnapToken($payload);

            $payment->update([
                'raw_response' => ['snap_token' => $snapToken],
                'amount' => $grossAmount,
            ]);

            $paymentLink = url("/payment/continue/{$orderId}");

            // ✅ 8️⃣ Send confirmation email
            if ($reservation->customer_email) {
                Mail::to($reservation->customer_email)->send(
                    new ReservationCreatedMail($reservation, $paymentLink)
                );
            }

            return response()->json([
                'snapToken' => $snapToken,
                'reservation_id' => $reservation->id,
                'amount' => $grossAmount,
            ]);

        } catch (\Exception $e) {
            \Log::error('Reservation store() failed: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    /**
     * Fetch menus for a restaurant
     */
    public function getMenus($restaurantId)
    {
        $menus = Menu::where('restaurant_id', $restaurantId)
            ->select('id', 'name', 'price')
            ->get();

        return response()->json($menus);
    }
}
