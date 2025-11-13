<?php

namespace App\Filament\Resources\Reservations\Pages;

use App\Filament\Resources\Reservations\ReservationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReservations extends ListRecords
{
    protected static string $resource = ReservationResource::class;

    protected function getHeaderActions(): array
    {

        $user = auth()->user();

        // 🚫 Hide the "Add New" button for managers
        if ($user->hasRole('manager')) {
            return []; // no create button
        }

        // ✅ Show the "Add New" button for everyone else
        return [
            CreateAction::make(),
        ];
    }
    
}
