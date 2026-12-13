<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasTranslations, HasUniqueSlug;

    public const TYPES = ['product' => 'Product', 'article' => 'Article'];

    protected $fillable = ['parent_id', 'type', 'slug', 'name', 'is_active', 'position'];

    protected $attributes = ['type' => 'product', 'is_active' => true, 'position' => 0];

    protected $translatable = ['name'];

    protected function casts(): array
    {
        return ['name' => 'array', 'is_active' => 'boolean'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
