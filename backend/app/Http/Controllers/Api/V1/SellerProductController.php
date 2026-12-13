<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\SellerProductResource;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class SellerProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return SellerProductResource::collection($this->shop($request)->products()->latest('id')->paginate(20));
    }

    public function show(Request $request, Product $product): SellerProductResource
    {
        $this->ensureOwner($request, $product);

        return new SellerProductResource($product);
    }

    public function store(ProductRequest $request): SellerProductResource
    {
        $product = new Product;
        $product->shop()->associate($this->shop($request));
        $product->slug = Product::uniqueSlug($request->input('title.en'));
        $this->save($product, $request);

        return new SellerProductResource($product);
    }

    public function update(ProductRequest $request, Product $product): SellerProductResource
    {
        $this->ensureOwner($request, $product);
        abort_if($product->status === 'pending', 409, 'This product is being reviewed.');
        $this->save($product, $request);

        return new SellerProductResource($product);
    }

    public function submit(Request $request, Product $product): SellerProductResource
    {
        $this->ensureOwner($request, $product);
        $product->submit();

        return new SellerProductResource($product);
    }

    private function save(Product $product, ProductRequest $request): void
    {
        $product->fill($request->safe()->except(['thumbnail', 'file']));

        if ($request->hasFile('thumbnail')) {
            $old = $product->thumbnail_path;
            $product->thumbnail_path = $request->file('thumbnail')->store('thumbnails', 'public');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
        }

        // A new file gets a new path, so buyers' copies can be versioned later.
        if ($request->hasFile('file')) {
            $product->file_path = $request->file('file')->store('products', 'local');
        }

        // Editing a live product sends it back for review.
        if ($product->status === 'approved' && $product->isDirty()) {
            $product->status = 'draft';
        }

        $product->save();
    }

    private function shop(Request $request): Shop
    {
        $shop = $request->user()->shop;
        abort_unless($shop && $shop->isApproved(), 403, 'Your shop must be approved first.');

        return $shop;
    }

    private function ensureOwner(Request $request, Product $product): void
    {
        abort_unless($product->shop_id === $this->shop($request)->id, 404);
    }
}
