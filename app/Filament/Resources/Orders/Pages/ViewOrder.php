<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;
    public function getHeaderActions(): array
    {
        return [
            Action::make('pay')
                ->label('Pay')
                ->color('success')
                ->action(function () {
                    return redirect()->route('midtrans.create', $this->record->id);
                }),

            // ✅ Export Receipt (PDF)
            Action::make('export_receipt')
                ->label('Export Receipt')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->action(function () {
                    $order = $this->record->load([
                        'reservation.restaurant',
                        'reservation.customer',
                        'details.menu',
                    ]);

                    $pdf = Pdf::loadView('exports.order-receipt', [
                        'order' => $order,
                    ]);

                    return response()->streamDownload(
                        fn() => print($pdf->output()),
                        'order-receipt-' . $order->id . '.pdf'
                    );
                }),
        ];
    }
}

