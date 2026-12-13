<?php

namespace App\Filament\Resources\Articles;

use App\Filament\Support\Translatable;
use App\Models\Article;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** News, tutorials, guides and footer pages. Writers see only their own. */
class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?int $navigationSort = 0;

    public static function typeOptions(): array
    {
        return Article::TYPES + (auth()->user()?->isStaff() ? [Article::PAGE => 'Footer page'] : []);
    }

    public static function form(Schema $schema): Schema
    {
        $isPage = fn (Get $get) => $get('type') === Article::PAGE;

        return $schema->components([
            Select::make('type')->options(fn () => static::typeOptions())->default('news')->required()->live(),
            Select::make('category_id')
                ->label('Category')
                ->options(fn () => Category::where('type', 'article')->orderBy('position')->get()
                    ->mapWithKeys(fn (Category $c) => [$c->id => $c->translate('name', 'en')]))
                ->hidden($isPage),
            Translatable::tabs(fn (string $locale, bool $isDefault) => [
                TextInput::make("title.{$locale}")->label('Title')->required($isDefault)->maxLength(160),
                Textarea::make("excerpt.{$locale}")->label('Short summary')->maxLength(300)->rows(2),
                MarkdownEditor::make("body.{$locale}")
                    ->label('Text')
                    ->required($isDefault)
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('articles'),
            ]),
            TextInput::make('slug')
                ->helperText('Leave empty to make it from the English title.')
                ->alphaDash()
                ->maxLength(180)
                ->unique(ignoreRecord: true),
            FileUpload::make('cover_path')->label('Cover image')->image()->disk('public')->directory('covers')->maxSize(2048),
            TextInput::make('series')->helperText('For tutorials in several parts.')->maxLength(120)->hidden($isPage),
            TextInput::make('series_position')->label('Part number')->numeric()->minValue(1)->hidden($isPage),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->state(fn (Article $record) => $record->translate('title', 'en'))->wrap(),
                TextColumn::make('type')->badge(),
                TextColumn::make('author.name')->placeholder('-'),
                TextColumn::make('status')->badge(),
                TextColumn::make('updated_at')->since()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('type')->options(fn () => static::typeOptions()),
                SelectFilter::make('status')->options(Article::STATUSES),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('submit')
                    ->label('Send for review')
                    ->requiresConfirmation()
                    ->visible(fn (Article $record) => ! auth()->user()->isStaff() && $record->status === 'draft')
                    ->action(fn (Article $record) => $record->submit()),
                Action::make('publish')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Article $record) => auth()->user()->isStaff() && $record->status !== 'published')
                    ->action(fn (Article $record) => $record->publish()),
                Action::make('backToDraft')
                    ->label(fn (Article $record) => $record->status === 'published' ? 'Unpublish' : 'Return to writer')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Article $record) => auth()->user()->isStaff() && $record->status !== 'draft')
                    ->action(fn (Article $record) => $record->backToDraft()),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        return $user->isStaff() ? $query : $query->where('author_id', $user->id);
    }

    public static function canEdit(Model $record): bool
    {
        return $record->canBeEditedBy(auth()->user());
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
