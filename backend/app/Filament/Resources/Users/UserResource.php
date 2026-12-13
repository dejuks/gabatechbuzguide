<?php

namespace App\Filament\Resources\Users;

use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** Administrators only. */
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function table(Table $table): Table
    {
        // Admins cannot change their own role or disable themselves.
        $isOther = fn (User $record) => $record->isNot(auth()->user());

        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('role')->badge(),
                IconColumn::make('is_active')->boolean(),
                TextColumn::make('created_at')->date()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('changeRole')
                    ->visible($isOther)
                    ->fillForm(fn (User $record) => ['role' => $record->role])
                    ->schema([Select::make('role')->options(User::ROLES)->required()])
                    ->action(fn (User $record, array $data) => $record->forceFill(['role' => $data['role']])->save()),
                Action::make('toggleActive')
                    ->label(fn (User $record) => $record->is_active ? 'Disable' : 'Enable')
                    ->visible($isOther)
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->forceFill(['is_active' => ! $record->is_active])->save();
                        if (! $record->is_active) {
                            $record->tokens()->delete();
                        }
                    }),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListUsers::route('/')];
    }
}
