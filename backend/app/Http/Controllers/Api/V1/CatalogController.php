<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Public, read-only endpoints used by the Next.js site. */
class CatalogController extends Controller
{
    public function languages(): JsonResponse
    {
        return response()->json([
            'default' => config('gabacloud.default_locale'),
            'languages' => collect(config('gabacloud.locales'))
                ->map(fn (array $info, string $code) => ['code' => $code] + $info)
                ->values(),
        ]);
    }

    public function categories(Request $request): JsonResponse
    {
        $type = $request->query('type') === 'article' ? 'article' : 'product';
        $categories = Category::where('type', $type)->where('is_active', true)->orderBy('position')->get();

        return response()->json(['data' => $categories->map(fn (Category $c) => [
            'id' => $c->id,
            'parent_id' => $c->parent_id,
            'slug' => $c->slug,
            'name' => $c->translate('name'),
        ])]);
    }

    public function products(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string'],
            'shop' => ['nullable', 'string'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $products = Product::published()
            ->with(['category', 'shop'])
            ->when($filters['category'] ?? null, fn ($q, $slug) => $q->whereRelation('category', 'slug', $slug))
            ->when($filters['shop'] ?? null, fn ($q, $slug) => $q->whereRelation('shop', 'slug', $slug))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->search($term))
            ->latest('published_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function product(string $slug): ProductResource
    {
        return new ProductResource(Product::published()->with(['category', 'shop'])->where('slug', $slug)->firstOrFail());
    }

    public function shop(string $slug): JsonResponse
    {
        $shop = Shop::where('slug', $slug)->where('status', 'approved')->firstOrFail();

        return response()->json(['shop' => [
            'slug' => $shop->slug,
            'name' => $shop->name,
            'description' => $shop->translate('description'),
        ]]);
    }
}
