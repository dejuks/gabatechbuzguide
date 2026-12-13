<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'type' => ['nullable', Rule::in(array_keys(Article::TYPES))],
            'category' => ['nullable', 'string'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $articles = Article::published()
            ->where('type', '!=', Article::PAGE)
            ->with(['category', 'author'])
            ->when($filters['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($filters['category'] ?? null, fn ($q, $slug) => $q->whereRelation('category', 'slug', $slug))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->search($term))
            ->latest('published_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return ArticleResource::collection($articles);
    }

    public function show(string $slug): ArticleResource
    {
        return new ArticleResource(
            Article::published()->where('type', '!=', Article::PAGE)->where('slug', $slug)->firstOrFail(),
        );
    }

    public function page(string $slug): ArticleResource
    {
        return new ArticleResource(
            Article::published()->where('type', Article::PAGE)->where('slug', $slug)->firstOrFail(),
        );
    }
}
