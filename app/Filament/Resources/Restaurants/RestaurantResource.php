<?php
namespace App\Filament\Resources\Restaurants;

use App\Filament\Resources\Menus\MenuResource;
use App\Filament\Resources\Restaurants\Pages\CreateRestaurant;
use App\Filament\Resources\Restaurants\Pages\EditRestaurant;
use App\Filament\Resources\Restaurants\Pages\ListRestaurants;
use App\Models\Restaurant;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use BackedEnum;
use UnitEnum;       

class RestaurantResource extends Resource
{
    protected static ?string $model = Restaurant::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static UnitEnum|string|null $navigationGroup = 'Restaurants';
    protected static ?string $navigationLabel = 'Restaurants';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Textarea::make('description'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id'),
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('description')->limit(50),
        ])->actions([
            EditAction::make(),
            Action::make('manage_menus')
                ->label('Manage Menus')
                ->url(fn($record) => app()->runningInConsole()
                    ? '#'
                    : MenuResource::getUrl('index', [
                        'filter[restaurant_id]' => $record->id,
                    ])
                ),
        ]);
    }

    public static function getPages(): array
    {
        if (app()->runningInConsole()) {
            return [];
        }
        return [
            'index' => ListRestaurants::route('/'),
            'create' => CreateRestaurant::route('/create'),
            'edit' => EditRestaurant::route('/{record}/edit'),
        ];
    }
        public static function canViewAny(): bool
        {
            return auth()->user()->hasAnyRole(['admin']);
        }

    public static function canCreate(): bool
    {
        return auth()->user()->can('manage reservations');
    }
}
