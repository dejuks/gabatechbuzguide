<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\HasUniqueSlug;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasTranslations, HasUniqueSlug;

    /** Listed on the site. */
    public const TYPES = ['news' => 'News', 'tutorial' => 'Tutorial', 'guide' => 'Guide'];

    /** Footer pages. Only editors and admins manage them. */
    public const PAGE = 'page';

    public const STATUSES = ['draft' => 'Draft', 'pending' => 'Waiting for review', 'published' => 'Published'];

    protected $fillable = [
        'category_id', 'type', 'slug', 'title', 'excerpt', 'body', 'cover_path', 'series', 'series_position',
    ];

    protected $attributes = ['status' => 'draft'];

    protected $translatable = ['title', 'excerpt', 'body'];

    protected function casts(): array
    {
        return ['title' => 'array', 'excerpt' => 'array', 'body' => 'array', 'published_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published')->where('published_at', '<=', now());
    }

    public function submit(): void
    {
        if ($this->status !== 'draft') {
            throw new DomainException('Only drafts can be sent for review.');
        }
        $this->forceFill(['status' => 'pending'])->save();
    }

    public function publish(): void
    {
        $this->forceFill(['status' => 'published', 'published_at' => $this->published_at ?? now()])->save();
    }

    public function backToDraft(): void
    {
        $this->forceFill(['status' => 'draft'])->save();
    }

    /** Writers may change only their own drafts. */
    public function canBeEditedBy(User $user): bool
    {
        return $user->isStaff() || ($this->author_id === $user->id && $this->status === 'draft');
    }

    /** Markdown to HTML. Raw HTML and unsafe links are removed. */
    public function bodyHtml(): string
    {
        return Str::markdown($this->translate('body') ?? '', [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
