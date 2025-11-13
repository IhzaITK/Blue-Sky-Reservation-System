<?php

namespace App\Filament\Resources\Reservations\Tables;

use App\Models\Reservation;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;

class ReservationsTable
{
    public static function table(Table $table): Table
{
    $user = auth()->user();

    // Build header actions array
    $headerActions = [];
    if (! $user?->hasRole('manager')) {
        // Admins and staff get the create button
        $headerActions[] = CreateAction::make();
    }

    // Build row actions array
    $rowActions = [];
    if (! $user?->hasRole('manager')) {
        // Admins and staff get edit/delete per row
        $rowActions[] = ViewAction::make();
        $rowActions[] = EditAction::make();
        $rowActions[] = DeleteAction::make();
        }

    return $table
        ->columns([
            TextColumn::make('id'),
            TextColumn::make('restaurant.name')->label('Restaurant'),
            TextColumn::make('customer_name')->label('Nama pelanggan'),
            TextColumn::make('date')->date(),
            TextColumn::make('time')->label('Waktu'),
            TextColumn::make('people_count')->label('Banyak orang'),
            TextColumn::make('status'),
        ])
        ->actions($rowActions)
        ->headerActions($headerActions);
}
}
