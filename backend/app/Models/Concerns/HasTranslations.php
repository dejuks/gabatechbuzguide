<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * JSON columns keyed by language code. The model must cast them to "array"
 * and list them in $translatable.
 */
trait HasTranslations
{
    public function translate(string $attribute, ?string $locale = null): ?string
    {
        $values = $this->getAttribute($attribute) ?? [];
        $locale ??= app()->getLocale();
        $fallback = config('gabacloud.default_locale');

        return ($values[$locale] ?? null) ?: ($values[$fallback] ?? null);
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
}
