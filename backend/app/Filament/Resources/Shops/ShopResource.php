<?php

namespace App\Filament\Resources\Shops;

use App\Filament\Support\ReviewAction;
use App\Models\Shop;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ShopResource extends Resource
{
    protected static ?string $model = Shop::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isStaff();
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('user.name')->label('Owner'),
                TextColumn::make('user.email')->label('Email')->searchable(),
                TextColumn::make('phone'),
                TextColumn::make('bank_code')->label('Bank code')->placeholder('-'),
                TextColumn::make('account_name')->placeholder('-'),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->since()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([SelectFilter::make('status')->options(Shop::STATUSES)])
            ->recordActions([
                ReviewAction::approve(['pending', 'rejected', 'suspended']),
                ReviewAction::withReason('reject', ['pending']),
                ReviewAction::withReason('suspend', ['approved']),
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Shop::where('status', 'pending')->count() ?: null;
    }

    public static function canCreate(): bool
    {
        return false; // sellers apply from the website
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListShops::route('/')];
    }
}
