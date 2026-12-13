<?php

namespace App\Http\Resources;

use App\Services\ArticleSummarizer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'type' => $this->type,
            'title' => $this->translate('title'),
            'excerpt' => $this->translate('excerpt'),
            // The full text is only sent for a single article.
            'html' => $this->when($request->routeIs('api.article', 'api.page'), fn () => $this->bodyHtml()),
            'ai_summary' => $this->when($request->routeIs('api.article'), fn () => ArticleSummarizer::enabled()),
            'cover_url' => $this->cover_path ? Storage::disk('public')->url($this->cover_path) : null,
            'category' => $this->category
                ? ['slug' => $this->category->slug, 'name' => $this->category->translate('name')]
                : null,
            'author' => $this->author?->name,
            'series' => $this->series,
            'published_at' => $this->published_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
