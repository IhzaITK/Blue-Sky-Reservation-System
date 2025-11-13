<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use Carbon\Carbon;
use App\Models\Payment;
use Midtrans\Transaction;

class CancelStaleReservations extends Command
{
    protected $signature = 'reservations:cancel-stale';
    protected $description = 'Cancel unpaid or expired reservations automatically';

    public function handle()
    {
        $this->info('Checking stale reservations...');

        // You can adjust this time window (in minutes)
        $expirationMinutes = config('midtrans.expiration', 30);

        $expiredTime = Carbon::now()->subMinutes($expirationMinutes);

        $reservations = Reservation::where('status', 'pending')
            ->where('created_at', '<=', $expiredTime)
            ->get();

        foreach ($reservations as $reservation) {
            $this->info("Checking Reservation ID: {$reservation->id}");

            // Check if a payment exists and verify with Midtrans API
            $payment = Payment::where('reservation_id', $reservation->id)->first();

            if ($payment) {
                try {
                    $midtransStatus = Transaction::status($payment->order_id);
                    $transactionStatus = $midtransStatus['transaction_status'] ?? null;

                    if (in_array($transactionStatus, ['expire', 'cancel'])) {
                        $this->cancelReservation($reservation, $payment, "Midtrans status: $transactionStatus");
                    } else {
                        $this->info("Reservation {$reservation->id} still active (Midtrans status: $transactionStatus)");
                        continue;
                    }

                } catch (\Exception $e) {
                    $this->error("Error checking Midtrans API: " . $e->getMessage());
                }
            } else {
                // No payment, cancel based on time
                $this->cancelReservation($reservation, null, "No payment after {$expirationMinutes} minutes");
            }
        }

        $this->info('Stale reservation cleanup complete.');
        return Command::SUCCESS;
    }

    private function cancelReservation($reservation, $payment, $reason)
    {
        $reservation->update(['status' => 'cancelled']);

        if ($payment) {
            $payment->update(['status' => 'cancelled']);
        }

        // If you have table availability or inventory logic, add here
        // e.g. $reservation->table->increment('capacity');

        $this->warn("Reservation ID {$reservation->id} cancelled. Reason: $reason");
    }
}
