<?php

namespace App\Filament\Resources\Products;

use App\Filament\Support\ReviewAction;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-archive-box';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isStaff();
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail_path')->label('')->disk('public'),
                TextColumn::make('title')->state(fn (Product $record) => $record->translate('title', 'en'))->wrap(),
                TextColumn::make('shop.name')->searchable(),
                TextColumn::make('price')->money('ETB')->sortable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('updated_at')->since()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([SelectFilter::make('status')->options(Product::STATUSES)])
            ->recordActions([
                Action::make('details')
                    ->modalHeading('Product description')
                    ->modalContent(fn (Product $record) => view('filament.product-details', ['product' => $record]))
                    ->modalSubmitAction(false),
                Action::make('download')
                    ->visible(fn (Product $record) => (bool) $record->file_path)
                    ->action(fn (Product $record) => Storage::disk('local')->download(
                        $record->file_path,
                        $record->slug.'.'.pathinfo($record->file_path, PATHINFO_EXTENSION),
                    )),
                ReviewAction::approve(['pending']),
                ReviewAction::withReason('reject', ['pending']),
                ReviewAction::withReason('unpublish', ['approved']),
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Product::where('status', 'pending')->count() ?: null;
    }

    public static function canCreate(): bool
    {
        return false; // sellers upload their own products
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListProducts::route('/')];
    }
}
