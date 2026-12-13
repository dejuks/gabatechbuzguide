<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    /** Non-Latin titles produce an empty slug, so a random one is used then. */
    public static function uniqueSlug(string $text): string
    {
        $base = Str::limit(Str::slug($text), 100, '') ?: Str::lower(Str::random(8));
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
