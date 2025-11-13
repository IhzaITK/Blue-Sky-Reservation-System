<?php

namespace App\Filament\Resources\Menus;

use App\Filament\Resources\Menus\Pages;
use App\Models\Menu;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use UnitEnum;
use BackedEnum;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static UnitEnum|string|null $navigationGroup = 'Restaurants';
    protected static ?string $navigationLabel = 'Menus';

    /**
     * ✅ Filament 4 schema-based form definition.
     *    This replaces form() entirely.
     */
    public static function schema(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('restaurant_id')
                ->relationship('restaurant', 'name')
                ->label('Restaurant')
                ->required(),

            TextInput::make('name')
                ->label('Menu Name')
                ->required(),

            Textarea::make('description')
                ->label('Description'),

            TextInput::make('price')
                ->label('Price')
                ->numeric()
                ->required(),

            FileUpload::make('image')
                ->label('Menu Picture')
                ->image()
                ->directory('menus')
                ->maxSize(2048),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Picture')
                    ->square(),

                TextColumn::make('name')
                    ->label('Menu Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('restaurant.name')
                    ->label('Restaurant'),

                TextColumn::make('price')
                    ->label('Price')
                    ->money('IDR', true),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit' => Pages\EditMenu::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
        {
            return auth()->user()->hasAnyRole(['admin', 'manager']);
        }

    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'manager']);
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'manager']);
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasAnyRole(['admin', 'manager']);
    }   
}
    