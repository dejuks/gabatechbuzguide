<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Resources\Pages\EditRecord;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // An empty field keeps the address that readers and search engines know.
        if (empty($data['slug'])) {
            unset($data['slug']);
        }

        return $data;
    }
}
