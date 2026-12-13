<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $data['slug'] = ($data['slug'] ?? null) ?: Article::uniqueSlug($data['title']['en']);

        $article = new Article($data);
        $article->author()->associate(auth()->user());
        $article->save();

        return $article;
    }
}
