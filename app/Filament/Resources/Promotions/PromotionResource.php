<?php
namespace App\Filament\Resources\Promotions;

use App\Filament\Resources\Promotions\Pages\CreatePromotion;
use App\Filament\Resources\Promotions\Pages\EditPromotion;
use App\Filament\Resources\Promotions\Pages\ListPromotions;
use App\Models\Promotion;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use UnitEnum;
use BackedEnum;

class PromotionResource extends Resource
{
    protected static ?string $model = Promotion::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-tag';
    protected static UnitEnum|string|null $navigationGroup = 'Promotions';
    protected static ?string $navigationLabel = 'Promotions';


    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('title')
                ->label('Promotion Title')
                ->required(),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(3)
                ->required(),

            Forms\Components\FileUpload::make('image_path')
                ->label('Promotion Image')
                ->image()
                ->disk('public') // use public disk
                ->directory('promotions') // stored in storage/app/public/promotions
                ->visibility('public') // ensures it’s web-accessible
                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg'])
                ->preserveFilenames(), //

            Forms\Components\DatePicker::make('start_date')
                ->label('Start Date')
                ->required(),

            Forms\Components\DatePicker::make('end_date')
                ->label('End Date')
                ->required()
                ->after('start_date'),
        ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('start_date')->label('From')->date(),
                Tables\Columns\TextColumn::make('end_date')->label('To')->date(),
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Image')
                    ->disk('public'),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ]);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery();
    }




    public static function getPages(): array
    {
        return [
            'index' => ListPromotions::route('/'),
            'create' => CreatePromotion::route('/create'),
            'edit' => EditPromotion::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
        {
            return auth()->user()->hasAnyRole(['admin']);
        }

    public static function canCreate(): bool
    {
        return auth()->user()->can('manage promotions');
    }
}
