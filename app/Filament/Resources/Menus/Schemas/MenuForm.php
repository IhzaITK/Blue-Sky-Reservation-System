<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Models\Restaurant;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();

        return $schema->components([
            // 🍽 Restaurant selector
            Select::make('restaurant_id')
                ->label('Restaurant')
                ->required()
                ->options(function () use ($user) {
                    if ($user && $user->hasRole('admin')) {
                        return Restaurant::pluck('name', 'id');
                    }

                    if ($user && isset($user->restaurant_id)) {
                        return Restaurant::where('id', $user->restaurant_id)->pluck('name', 'id');
                    }

                    return [];
                })
                ->default(fn() => $user->restaurant_id ?? null)
                ->disabled(fn() => $user && !$user->hasRole('admin'))
                ->searchable(),

            TextInput::make('name')
                ->label('Nama Menu')
                ->required(),

            // 🧩 Category picker
            Select::make('category')
                ->label('Kategori')
                ->options([
                    'Appetizer' => 'Appetizer',
                    'Specialty' => 'Specialty',
                    'International' => 'International',
                    'Snack' => 'Snack',
                    'Pasta & Pizza' => 'Pasta & Pizza',
                    'Salad' => 'Salad',
                    'Indonesian Cuisine' => 'Indonesian Cuisine',
                    'Desserts' => 'Desserts',
                    'Signature Dishes' => 'Signature Dishes',
                    'Soup' => 'Soup',
                    'Seafood' => 'Seafood',
                    'Beverages' => 'Beverages',
                    'Sushi' => 'Sushi',
                    'Drinks' => 'Drinks',
                ])
                ->searchable()
                ->required(),

            Textarea::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),

            TextInput::make('price')
                ->label('Harga')
                ->required()
                ->numeric()
                ->prefix('Rp'),

            FileUpload::make('image')
                ->label('Gambar Menu')
                ->disk('public') // ✅ use public storage
                ->image()
                ->directory('menus'),
        ]);
    }
}
