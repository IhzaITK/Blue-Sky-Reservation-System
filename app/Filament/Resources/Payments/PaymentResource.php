<?php

namespace App\Filament\Resources\Payments;

use App\Filament\Resources\Payments\Pages\EditPayment;
use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use pxlrbt\FilamentExcel\Actions\ExportAction;
use Maatwebsite\Excel\Facades\Excel;
use BackedEnum;
use UnitEnum;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;
    protected static ?string $navigationLabel = 'Payments';
    protected static UnitEnum|string|null $navigationGroup = 'Payments';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('id')->disabled(),
            Forms\Components\TextInput::make('midtrans_order_id')->disabled(),
            Forms\Components\TextInput::make('amount')->disabled(),
            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'failed' => 'Failed',
                ])
                ->disabled(fn() => auth()->user()?->hasAnyRole(['manager', 'staff'])),
            Forms\Components\Textarea::make('raw_response')->disabled(),
        ]);
    }

    public static function table(Table $table): Table
    {
        $user = auth()->user();

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID'),
                Tables\Columns\TextColumn::make('reservation.id')->label('Reservation'),
                Tables\Columns\TextColumn::make('midtrans_order_id')->label('Order ID')->searchable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->money('idr', true),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'paid',
                        'danger' => 'failed',
                    ]),
                Tables\Columns\TextColumn::make('created_at')->label('Created')->dateTime(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->headerActions([
                    // ✅ Excel Export with Date Range
                    ExportAction::make('export_excel')
                        ->label('Export to Excel')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->label('Filter by Status')
                                ->options([
                                    'pending' => 'Pending',
                                    'paid' => 'Paid',
                                    'failed' => 'Failed',
                                ])
                                ->placeholder('All Status'),

                            Forms\Components\DatePicker::make('start_date')
                                ->label('From Date')
                                ->maxDate(now()),

                            Forms\Components\DatePicker::make('end_date')
                                ->label('To Date')
                                ->maxDate(now()),
                        ])
                        ->action(function (array $data) {
                            $query = static::getEloquentQuery()->with('reservation');

                            // ✅ Filter by status
                            if (!empty($data['status'])) {
                                $query->whereRaw('LOWER(status) = ?', [strtolower($data['status'])]);
                            }

                            // ✅ Filter by date range (based on created_at)
                            if (!empty($data['start_date'])) {
                                $query->whereDate('created_at', '>=', $data['start_date']);
                            }
                            if (!empty($data['end_date'])) {
                                $query->whereDate('created_at', '<=', $data['end_date']);
                            }

                            $payments = $query->get([
                                'id',
                                'midtrans_order_id',
                                'amount',
                                'status',
                                'created_at',
                            ]);

                            return \Maatwebsite\Excel\Facades\Excel::download(
                                new \App\Exports\PaymentsExport($payments),
                                'payments-' . now()->format('Y-m-d') . '.xlsx'
                            );
                        }),

                    // ✅ PDF Export with Date Range
                    Action::make('export_pdf')
                        ->label('Export to PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->label('Filter by Status')
                                ->options([
                                    'pending' => 'Pending',
                                    'paid' => 'Paid',
                                    'failed' => 'Failed',
                                ])
                                ->placeholder('All Status'),

                            Forms\Components\DatePicker::make('start_date')
                                ->label('From Date')
                                ->maxDate(now()),

                            Forms\Components\DatePicker::make('end_date')
                                ->label('To Date')
                                ->maxDate(now()),
                        ])
                        ->action(function (array $data) {
                            $query = static::getEloquentQuery()->with('reservation');

                            if (!empty($data['status'])) {
                                $query->whereRaw('LOWER(status) = ?', [strtolower($data['status'])]);
                            }

                            if (!empty($data['start_date'])) {
                                $query->whereDate('created_at', '>=', $data['start_date']);
                            }
                            if (!empty($data['end_date'])) {
                                $query->whereDate('created_at', '<=', $data['end_date']);
                            }

                            $payments = $query->get();

                            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.payments-pdf', [
                                'payments' => $payments,
                            ]);

                            return response()->streamDownload(
                                fn() => print($pdf->output()),
                                'payments-' . now()->format('Y-m-d') . '.pdf'
                            );
                        }),
                ])  
            ->actions([
                EditAction::make()
                    ->visible(fn() => $user?->hasRole('admin')), // only admin sees edit
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }

    /**
     * 🔒 Role-based data visibility
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->latest();
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return $query; // Admin → all payments
        }

        if ($user?->hasRole('manager')) {
            return $query; // Manager → all payments (no restriction)
        }

        // Staff → only their restaurant’s payments
        if ($user?->restaurant_id) {
            return $query->whereHas('reservation', function ($q) use ($user) {
                $q->where('restaurant_id', $user->restaurant_id);
            });
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * ✅ Permission controls
     */
    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user?->hasAnyRole(['admin', 'manager', 'staff']) ?? false;
    }

    public static function canCreate(): bool
    {
        // Payments are created automatically
        return false;
    }

    public static function canEdit($record): bool
    {
        // Only admins can edit
        return auth()->user()?->hasRole('admin');
    }

    public static function canDelete($record): bool
    {
        // Only admins can delete
        return auth()->user()?->hasRole('admin');
    }
}
