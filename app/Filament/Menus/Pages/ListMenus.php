<?php

namespace App\Filament\Resources\Menus\Pages;

use App\Filament\Resources\Menus\MenuResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    // ✅ This makes the Create button appear
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
