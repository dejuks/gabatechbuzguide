<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\HasUniqueSlug;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasTranslations, HasUniqueSlug;

    public const STATUSES = [
        'draft' => 'Draft',
        'pending' => 'Waiting for review',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    protected $fillable = ['category_id', 'title', 'summary', 'description', 'price', 'sale_price'];

    protected $hidden = ['file_path'];

    protected $attributes = ['status' => 'draft', 'currency' => 'ETB'];

    protected $translatable = ['title', 'summary', 'description'];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'summary' => 'array',
            'description' => 'array',
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** What the public may see: an approved product in an approved shop. */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'approved')
            ->whereHas('shop', fn (Builder $shop) => $shop->where('status', 'approved'));
    }

    /** Matches the title in the visitor's language or in English, ignoring case. */
    public function scopeSearch(Builder $query, string $term): void
    {
        $like = '%'.mb_strtolower(addcslashes($term, '%_')).'%';
        $grammar = $query->getQuery()->getGrammar();
        $columns = array_unique(['title->'.app()->getLocale(), 'title->'.config('gabacloud.default_locale')]);

        $query->where(function (Builder $inner) use ($columns, $grammar, $like) {
            foreach ($columns as $column) {
                $inner->orWhereRaw('lower('.$grammar->wrap($column).') like ?', [$like]);
            }
        });
    }

    public function submit(): void
    {
        if (! $this->shop->isApproved()) {
            throw new DomainException('Your shop must be approved first.');
        }
        if (! in_array($this->status, ['draft', 'rejected'], true)) {
            throw new DomainException('Only draft or rejected products can be submitted.');
        }
        if (! $this->file_path) {
            throw new DomainException('Upload the product file before submitting.');
        }

        $this->forceFill(['status' => 'pending', 'rejection_reason' => null])->save();
    }

    public function approve(User $reviewer): void
    {
        $this->ensurePending();
        $this->forceFill([
            'status' => 'approved',
            'rejection_reason' => null,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'published_at' => $this->published_at ?? now(),
        ])->save();
    }

    public function reject(User $reviewer, string $reason): void
    {
        $this->ensurePending();
        $this->forceFill([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ])->save();
    }

    /** Takes a live product off the site. */
    public function unpublish(User $reviewer, string $reason): void
    {
        if ($this->status !== 'approved') {
            throw new DomainException('Only approved products can be unpublished.');
        }
        $this->forceFill([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ])->save();
    }

    private function ensurePending(): void
    {
        if ($this->status !== 'pending') {
            throw new DomainException('This product is not waiting for review.');
        }
    }
}
