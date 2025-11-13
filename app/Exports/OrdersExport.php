<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class OrdersExport implements FromCollection, WithHeadings, WithEvents
{
    protected Collection $orders;
    protected $total;

    public function __construct(Collection $orders, $total)
    {
        $this->orders = $orders;
        $this->total = $total;
    }

    public function collection()
    {
        return $this->orders->map(function ($order) {
            return [
                'Order ID' => $order->id,
                'Reservation ID' => $order->reservation_id,
                'Restaurant' => $order->reservation?->restaurant?->name ?? '-',
                'Total Price' => $order->total_price,
                'Created At' => $order->created_at->format('Y-m-d H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Order ID',
            'Reservation ID',
            'Restaurant',
            'Total Price',
            'Created At',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $row = $this->orders->count() + 2;
                $event->sheet->setCellValue("C{$row}", 'Total');
                $event->sheet->setCellValue("D{$row}", $this->total);
                $event->sheet->getStyle("C{$row}:D{$row}")->getFont()->setBold(true);
            },
        ];
    }
}
