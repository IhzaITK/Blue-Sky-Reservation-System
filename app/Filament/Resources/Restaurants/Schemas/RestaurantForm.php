<?php

namespace App\Filament\Resources\Restaurants\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RestaurantForm
{
  public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')->required(),
            Textarea::make('description'),
            FileUpload::make('image_path')->image()->directory('restaurants')->enableOpen(),
        ]);
    }
}
