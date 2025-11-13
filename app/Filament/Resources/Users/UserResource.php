<?php
namespace App\Filament\Resources\Users;

use App\Models\User;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use BackedEnum;
use Notification;
use UnitEnum;
// ✅ Required for PHP to know the enum interface




class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';
    protected static UnitEnum|string|null $navigationGroup = 'User Management';
    protected static ?string $navigationLabel = 'Users';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(255),
            Forms\Components\TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('password')
                ->password()
                ->maxLength(255)
                ->dehydrateStateUsing(fn ($state, $record) =>
                    filled($state) ? bcrypt($state) : $record->password
                )
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $context) => $context === 'create')
                ->afterStateUpdated(function ($state) {
                    if (blank($state)) {
                        Notification::make()
                            ->title('Password not changed')
                            ->body('The password will remain unchanged if left empty.')
                            ->warning()
                            ->send();
                    }
                })
                ->hint('Leave blank to keep current password'),
            Forms\Components\Select::make('roles')->multiple()->relationship('roles','name')->preload()->searchable(),
            Forms\Components\Select::make('restaurant_id')
                ->relationship('restaurant', 'name')
                ->preload()
                ->searchable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->label('ID'),
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('email')->searchable(),
            Tables\Columns\TextColumn::make('roles.name')->label('Roles')->badge(),
            Tables\Columns\TextColumn::make('restaurant.name')->label('Restaurant')->badge(),
        ])->actions([
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

        public static function canViewAny(): bool
        {
            return auth()->user()->hasAnyRole(['admin']);
        }

    public static function canCreate(): bool
    {
        return auth()->user()->can('manage users');
    }
}
