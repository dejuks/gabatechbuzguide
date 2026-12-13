<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Support\Translatable;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isStaff();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translatable::tabs(fn (string $locale, bool $isDefault) => [
                TextInput::make("name.{$locale}")->label('Name')->required($isDefault)->maxLength(120),
            ]),
            TextInput::make('slug')->required()->alphaDash()->maxLength(140)->unique(ignoreRecord: true),
            Select::make('type')->options(Category::TYPES)->default('product')->required(),
            Select::make('parent_id')
                ->label('Parent')
                ->options(fn (?Category $record) => Category::whereKeyNot($record?->id ?? 0)->get()
                    ->mapWithKeys(fn (Category $c) => [$c->id => $c->translate('name', 'en')])),
            TextInput::make('position')->numeric()->default(0)->required(),
            Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->state(fn (Category $record) => $record->translate('name', 'en')),
                TextColumn::make('slug')->searchable(),
                TextColumn::make('type')->badge(),
                IconColumn::make('is_active')->boolean(),
                TextColumn::make('position')->sortable(),
            ])
            ->defaultSort('position')
            ->recordActions([EditAction::make()]);
    }

    public static function canDelete(Model $record): bool
    {
        return false; // switch "is_active" off instead
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
