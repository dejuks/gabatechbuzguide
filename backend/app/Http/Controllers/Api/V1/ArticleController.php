<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Services\ArticleSummarizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Throwable;

class ArticleController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'type' => ['nullable', Rule::in(array_keys(Article::TYPES))],
            'category' => ['nullable', 'string'],
            'q' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(['latest', 'popular'])],
            'limit' => ['nullable', 'integer', 'between:1,12'],
        ]);

        $articles = Article::published()
            ->where('type', '!=', Article::PAGE)
            ->with(['category', 'author'])
            ->when($filters['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($filters['category'] ?? null, fn ($q, $slug) => $q->whereRelation('category', 'slug', $slug))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->search($term))
            ->when(($filters['sort'] ?? null) === 'popular', fn ($q) => $q->where('views', '>', 0)->orderByDesc('views'))
            ->latest('published_at')
            ->latest('id')
            ->paginate((int) ($filters['limit'] ?? 12))
            ->withQueryString();

        return ArticleResource::collection($articles);
    }

    public function show(string $slug): ArticleResource
    {
        return new ArticleResource($this->find($slug));
    }

    /** Counts one reading per visitor address per day. */
    public function view(Request $request, string $slug): Response
    {
        $article = $this->find($slug);

        if (Cache::add("viewed:{$article->id}:".sha1((string) $request->ip()), true, now()->addDay())) {
            // toBase() leaves updated_at alone: a reading is not an edit.
            Article::whereKey($article->id)->toBase()->increment('views');
        }

        return response()->noContent();
    }

    public function summary(string $slug, ArticleSummarizer $summarizer): JsonResponse
    {
        $article = $this->find($slug);
        abort_unless(ArticleSummarizer::enabled(), 503, 'AI summaries are not set up.');

        try {
            $summary = $summarizer->summarize($article, app()->getLocale());
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'The summary is not available right now.'], 502);
        }

        return response()->json(['data' => ['summary' => $summary]]);
    }

    private function find(string $slug): Article
    {
        return Article::published()->where('type', '!=', Article::PAGE)->where('slug', $slug)->firstOrFail();
    }

    public function page(string $slug): ArticleResource
    {
        return new ArticleResource(
            Article::published()->where('type', Article::PAGE)->where('slug', $slug)->firstOrFail(),
        );
    }
}
