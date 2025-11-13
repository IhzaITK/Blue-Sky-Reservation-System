<?php

namespace App\Filament\Resources\Customers;

use App\Filament\Resources\Customers\Pages\CreateCustomer;
use App\Filament\Resources\Customers\Pages\EditCustomer;
use App\Filament\Resources\Customers\Pages\ListCustomers;
use App\Models\Customer;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    // Use a simple string icon and a simple string navigation group so Filament shows it correctly
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static UnitEnum|string|null $navigationGroup = 'Reservations';

    protected static ?string $navigationLabel = 'Customers';

    /**
     * Form schema for Create / Edit
     */
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')
                ->label('Name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('phone')
                ->label('Phone')
                ->tel()
                ->nullable()
                ->maxLength(50),
        ]);
    }

    /**
     * Table schema for listing customers
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    /**
     * Any relations (none for now)
     */
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    /**
     * Register pages using the resource-specific page classes.
     * IMPORTANT: Use your resource page classes (ListCustomers/CreateCustomer/EditCustomer)
     * — DO NOT use Filament's generic ListRecords/CreateRecord/EditRecord classes here.
     */
    public static function getPages(): array
    {
        return [
            'index' => ListCustomers::route('/'),
            'create' => CreateCustomer::route('/create'),
            'edit' => EditCustomer::route('/{record}/edit'),
        ];
    }
        public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'staff']);
    }
}
