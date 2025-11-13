<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Menu;
use App\Models\Restaurant;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;
use Barryvdh\DomPDF\Facade\Pdf;
use pxlrbt\FilamentExcel\Actions\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use App\Exports\OrdersExport;
use Filament\Actions\Action;
use BackedEnum;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static UnitEnum|string|null $navigationGroup = 'Reservations';
    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static ?string $navigationLabel = 'Orders';

    protected static bool $shouldRegisterNavigation = false;


    /**
     * 🔒 Restrict visible data by restaurant ownership
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return $query;
        }

        if ($user?->restaurant_id) {
            return $query->whereHas('reservation', function ($q) use ($user) {
                $q->where('restaurant_id', $user->restaurant_id);
            });
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * 🧠 Permission methods
     */
    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'manager', 'staff']) ?? false;
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();
        return $user?->hasAnyRole(['admin', 'staff']) && isset($user->restaurant_id);
    }

    public static function canView($record): bool
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) return true;

        return isset($user->restaurant_id)
            && $record->reservation?->restaurant_id === $user->restaurant_id;
    }

    public static function canEdit($record): bool
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) return true;

        return isset($user->restaurant_id)
            && $record->reservation?->restaurant_id === $user->restaurant_id;
    }

    public static function canDelete($record): bool
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) return true;

        return isset($user->restaurant_id)
            && $record->reservation?->restaurant_id === $user->restaurant_id;
    }

    /**
     * 🧾 Form
     */
    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Select::make('reservation_id')
                ->label('Reservation')
                ->options(function () {
                    $user = auth()->user();

                    if ($user->hasRole('admin')) {
                        return Reservation::pluck('id', 'id');
                    }

                    if ($user->restaurant_id) {
                        return Reservation::where('restaurant_id', $user->restaurant_id)
                            ->pluck('id', 'id');
                    }

                    return [];
                })
                ->required(),

            Repeater::make('details')
                ->label('Order Details')
                ->relationship()
                ->schema([
                    Select::make('menu_id')
                        ->label('Menu')
                        ->options(function () {
                            $user = auth()->user();

                            if ($user->hasRole('admin')) {
                                return Menu::pluck('name', 'id');
                            }

                            if ($user->restaurant_id) {
                                return Menu::where('restaurant_id', $user->restaurant_id)
                                    ->pluck('name', 'id');
                            }

                            return [];
                        })
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $price = Menu::find($state)?->price ?? 0;
                            $set('price', $price);
                            $set('total_price', $price);
                        }),

                    TextInput::make('quantity')
                        ->numeric()
                        ->default(1)
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $price = (float) $get('price');
                            $set('total_price', $price * $state);
                        }),

                    TextInput::make('price')->numeric()->disabled(),
                    TextInput::make('total_price')->numeric()->disabled(),
                ])
                ->columns(4),
        ]);
    }

    /**
     * 📋 Table
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('Order ID'),
                TextColumn::make('reservation.restaurant.name')->label('Restaurant'),
                TextColumn::make('reservation.id')->label('Reservation ID'),
                TextColumn::make('total_price')->label('Total Price')->money('idr'),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->headerActions([
                // ✅ Excel Export
                ExportAction::make('export_excel')
                    ->label('Export to Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        Select::make('restaurant_id')
                            ->label('Filter by Restaurant')
                            ->options(Restaurant::pluck('name', 'id'))
                            ->searchable()
                            ->placeholder('All Restaurants'),
                    ])
                    ->action(function (array $data) {
                        $query = Order::with(['reservation.restaurant']);

                        if (!empty($data['restaurant_id'])) {
                            $query->whereHas('reservation', function ($q) use ($data) {
                                $q->where('restaurant_id', $data['restaurant_id']);
                            });
                        }

                        $orders = $query->get(['id', 'reservation_id', 'total_price', 'created_at']);
                        $total = $orders->sum('total_price');

                        $total = $orders->sum('total_price');

                        return \Maatwebsite\Excel\Facades\Excel::download(
                            new OrdersExport($orders, $total),
                            'orders-' . now()->format('Y-m-d') . '.xlsx'
                        );

                    }),

                // ✅ PDF Export
                Action::make('export_pdf')
                    ->label('Export to PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->form([
                        Select::make('restaurant_id')
                            ->label('Filter by Restaurant')
                            ->options(Restaurant::pluck('name', 'id'))
                            ->searchable()
                            ->placeholder('All Restaurants'),
                    ])
                    ->action(function (array $data) {
                        $query = Order::with(['reservation.restaurant']);

                        if (!empty($data['restaurant_id'])) {
                            $query->whereHas('reservation', function ($q) use ($data) {
                                $q->where('restaurant_id', $data['restaurant_id']);
                            });
                        }

                        $orders = $query->get();
                        $total = $orders->sum('total_price');

                        $pdf = Pdf::loadView('exports.orders-pdf', [
                            'orders' => $orders,
                            'total' => $total,
                        ]);

                        return response()->streamDownload(
                            fn() => print($pdf->output()),
                            'orders-' . now()->format('Y-m-d') . '.pdf'
                        );
                    }),
            ])
            ->actions([
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->contentFooter(function ($livewire) {
                // ✅ Show total price in table footer
                $total = $livewire->getFilteredTableQuery()->sum('total_price');
                return view('filament.orders.total-footer', ['total' => $total]);
            });
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route(path: '/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }
}
