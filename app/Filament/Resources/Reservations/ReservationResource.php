<?php

namespace App\Filament\Resources\Reservations;

use App\Filament\Resources\Reservations\Pages\CreateReservation;
use App\Filament\Resources\Reservations\Pages\EditReservation;
use App\Filament\Resources\Reservations\Pages\ListReservations;
use App\Filament\Resources\Reservations\Pages\ViewReservation;
use App\Models\Reservation;
use App\Models\Menu;
use App\Models\Restaurant;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Forms;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Maatwebsite\Excel\Excel;
use pxlrbt\FilamentExcel\Actions\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;
use UnitEnum;
use Carbon\Carbon;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;
    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedCalendar;
    protected static UnitEnum|string|null $navigationGroup = 'Reservations';
    protected static ?string $navigationLabel = 'Reservations';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Select::make('restaurant_id')
                ->label('Restaurant')
                ->options(function () {
                    $user = auth()->user();
                    if ($user->hasRole('admin')) {
                        return Restaurant::pluck('name', 'id');
                    }
                    if ($user->restaurant_id) {
                        return Restaurant::where('id', $user->restaurant_id)->pluck('name', 'id');
                    }
                    return [];
                })
                ->default(fn() => auth()->user()->restaurant_id)
                ->disabled(fn() => auth()->user()->hasRole('staff'))
                ->dehydrated(true)
                ->required(),

            Forms\Components\TextInput::make('customer_name')
                ->label('Nama Pelanggan')
                ->required(),

            Forms\Components\TextInput::make('customer_email')
                ->label('Email Pelanggan')
                ->email()
                ->required(),

            Forms\Components\TextInput::make('customer_phone')
                ->label('Nomor Telepon Pelanggan')
                ->tel()
                ->required()
                ->placeholder('e.g. +62 812 3456 7890'),

            Forms\Components\Repeater::make('menu_items')
                ->label('Menu & Minuman')
                ->schema([
                    Forms\Components\Select::make('menu_id')
                        ->label('Menu')
                        ->options(function () {
                            $user = auth()->user();
                            if ($user->hasRole('admin')) {
                                return Menu::pluck('name', 'id');
                            }
                            if ($user->restaurant_id) {
                                return Menu::where('restaurant_id', $user->restaurant_id)->pluck('name', 'id');
                            }
                            return [];
                        })
                        ->searchable()
                        ->reactive(),
                    Forms\Components\TextInput::make('quantity')
                        ->label('Qty')
                        ->numeric()
                        ->default(1),
                ])
                ->columns(3),

            Forms\Components\DatePicker::make('date')
                ->label('Tanggal')
                ->minDate(now()->timezone('Asia/Singapore')->startOfDay()) // Prevent yesterday
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $now = now()->timezone('Asia/Singapore');
                    if ($state && \Carbon\Carbon::parse($state)->isBefore($now->startOfDay())) {
                        $set('date', $now->toDateString());
                    }
                })
                ->required(),

            Forms\Components\TimePicker::make('time')
                ->label('Waktu')
                ->withoutSeconds()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set, $get) {
                    $selectedDate = \Carbon\Carbon::parse($get('date'))->timezone('Asia/Singapore');
                    $now = now()->timezone('Asia/Singapore');

                    // If the selected date is today, block past times
                    if ($selectedDate->isSameDay($now) && $state) {
                        $selectedTime = \Carbon\Carbon::parse($state, 'Asia/Singapore');
                        if ($selectedTime->lessThan($now)) {
                            $set('time', $now->format('H:i'));
                        }
                    }
                })
                ->required(),


            Forms\Components\TextInput::make('people_count')
                ->label('Banyak Orang')
                ->numeric()
                ->default(1)
                ->required(),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'cancelled' => 'Cancelled',
                ])
                ->default('pending'),
        ]);
    }

    public static function table(Table $table): Table
    {
        $user = auth()->user();
        $rowActions = [];

        if (!$user?->hasRole('manager')) {
            $rowActions[] = EditAction::make();
            $rowActions[] = DeleteAction::make();
        }

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('restaurant.name')->label('Restaurant')->searchable(),
                Tables\Columns\TextColumn::make('customer_name')->label('Nama Pelanggan')->searchable(),
                Tables\Columns\TextColumn::make('customer_email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('date')->label('Tanggal')->sortable(),
                Tables\Columns\TextColumn::make('time')->label('Waktu'),
                Tables\Columns\TextColumn::make('people_count')->label('Banyak Orang'),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'confirmed',
                        'danger' => 'cancelled',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->searchable()
            ->filters([])
            ->headerActions([
                ExportAction::make('export_excel')
                    ->label('Export to Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        Forms\Components\Select::make('restaurant_id')
                            ->label('Filter by Restaurant')
                            ->options(Restaurant::pluck('name', 'id'))
                            ->searchable()
                            ->placeholder('All Restaurants'),
                        Forms\Components\DatePicker::make('start_date')
                            ->label('From Date')
                            ->maxDate(now()),
                        Forms\Components\DatePicker::make('end_date')
                            ->label('To Date')
                            ->maxDate(now()),
                    ])
                    ->action(function (array $data) {
                        $query = static::getEloquentQuery()->with('restaurant');
                        if (!empty($data['restaurant_id'])) {
                            $query->where('restaurant_id', $data['restaurant_id']);
                        }
                        if (!empty($data['start_date'])) {
                            $query->whereDate('date', '>=', $data['start_date']);
                        }
                        if (!empty($data['end_date'])) {
                            $query->whereDate('date', '<=', $data['end_date']);
                        }

                        $reservations = $query->get([
                            'id',
                            'restaurant_id',
                            'customer_name',
                            'customer_email',
                            'date',
                            'time',
                            'people_count',
                            'status',
                        ]);

                        return \Maatwebsite\Excel\Facades\Excel::download(
                            new \App\Exports\ReservationsExport($reservations),
                            'reservations-' . now()->format('Y-m-d') . '.xlsx'
                        );
                    }),

                Action::make('export_pdf')
                    ->label('Export to PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->form([
                        Forms\Components\Select::make('restaurant_id')
                            ->label('Filter by Restaurant')
                            ->options(Restaurant::pluck('name', 'id'))
                            ->searchable()
                            ->placeholder('All Restaurants'),
                        Forms\Components\DatePicker::make('start_date')
                            ->label('From Date')
                            ->maxDate(now()),
                        Forms\Components\DatePicker::make('end_date')
                            ->label('To Date')
                            ->maxDate(now()),
                    ])
                    ->action(function (array $data) {
                        $query = static::getEloquentQuery()->with('restaurant');
                        if (!empty($data['restaurant_id'])) {
                            $query->where('restaurant_id', $data['restaurant_id']);
                        }
                        if (!empty($data['start_date'])) {
                            $query->whereDate('date', '>=', $data['start_date']);
                        }
                        if (!empty($data['end_date'])) {
                            $query->whereDate('date', '<=', $data['end_date']);
                        }

                        $reservations = $query->get();

                        $pdf = Pdf::loadView('exports.reservations-pdf', [
                            'reservations' => $reservations,
                        ]);

                        return response()->streamDownload(
                            fn() => print($pdf->output()),
                            'reservations-' . now()->format('Y-m-d') . '.pdf'
                        );
                    }),
            ])
            ->actions([
                Action::make('view_order')
                    ->label('View Order')
                    ->icon('heroicon-o-eye')
                    ->url(fn($record) => route('filament.admin.resources.orders.view', ['record' => $record->order?->id]))
                    ->visible(fn($record) => $record->order !== null),
                ...$rowActions,
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReservations::route('/'),
            'create' => CreateReservation::route('/create'),
            'edit' => EditReservation::route('/{record}/edit'),
            'view' => ViewReservation::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->latest();
        $user = auth()->user();

        if ($user->hasRole('admin')) return $query;
        if ($user->restaurant_id) {
            return $query->where('restaurant_id', $user->restaurant_id);
        }
        return $query->whereRaw('1 = 0');
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'staff']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'staff']);
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'staff']);
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'staff']);
    }
}
