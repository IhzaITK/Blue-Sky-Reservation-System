<?php

namespace App\Filament\Resources\Menus;

use App\Filament\Resources\Menus\Pages\CreateMenu;
use App\Filament\Resources\Menus\Pages\EditMenu;
use App\Filament\Resources\Menus\Pages\ListMenus;
use App\Filament\Resources\Menus\Schemas\MenuForm;
use App\Filament\Resources\Menus\Tables\MenusTable;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use BackedEnum;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Menus';
    protected static UnitEnum|string|null $navigationGroup = 'Restaurants';

    public static function form(Schema $schema): Schema
    {
        return MenuForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MenusTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMenus::route('/'),
            'create' => CreateMenu::route('/create'),
            'edit' => EditMenu::route('/{record}/edit'),
        ];
    }

    /**
     * 🔒 Restrict visible menus based on user role and restaurant.
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return $query;
        }

        if ($user?->restaurant_id) {
            return $query->where('restaurant_id', $user->restaurant_id);
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * ✅ Permissions
     */
    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user?->hasAnyRole(['admin', 'staff']) ?? false;
    }

    public static function canCreate(): bool
        {
            $user = auth()->user();

            if (! $user) return false;

            // Admins can always create
            if ($user->hasRole('admin')) {
                return true;
            }

            // Managers or staff need an assigned restaurant
            return $user->hasAnyRole(['manager', 'staff']) && isset($user->restaurant_id);
        }


    public static function canEdit($record): bool
    {
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return true;
        }

        return isset($user->restaurant_id) && $record->restaurant_id === $user->restaurant_id;
    }

    public static function canDelete($record): bool
    {
        $user = auth()->user();

        if ($user?->hasRole('admin')) {
            return true;
        }

        return isset($user->restaurant_id) && $record->restaurant_id === $user->restaurant_id;
    }

    /**
     * 🧠 Auto-assign restaurant_id when non-admin creates a menu.
     */
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        if (! $user?->hasRole('admin') && isset($user->restaurant_id)) {
            $data['restaurant_id'] = $user->restaurant_id;
        }

        return $data;
    }
}
