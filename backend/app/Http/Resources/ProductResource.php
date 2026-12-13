<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/** Public view of a product, in the requested language. */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->translate('title'),
            'summary' => $this->translate('summary'),
            'description' => $this->translate('description'),
            'price' => $this->price,
            'sale_price' => $this->sale_price,
            'currency' => $this->currency,
            'thumbnail_url' => $this->thumbnail_path ? Storage::disk('public')->url($this->thumbnail_path) : null,
            'category' => ['slug' => $this->category->slug, 'name' => $this->category->translate('name')],
            'shop' => ['slug' => $this->shop->slug, 'name' => $this->shop->name],
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}
