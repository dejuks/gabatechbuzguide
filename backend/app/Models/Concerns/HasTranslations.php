<?php

namespace App\Models\Concerns;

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
}
