<?php

namespace App\Filament\Support;

use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

/** One tab per language; only English is required. */
class Translatable
{
    /** @param  callable(string $locale, bool $isDefault): array  $fields */
    public static function tabs(callable $fields): Tabs
    {
        $tabs = [];

        foreach (config('gabacloud.locales') as $code => $info) {
            $tabs[] = Tab::make($info['name'])
                ->schema($fields($code, $code === config('gabacloud.default_locale')));
        }

        return Tabs::make('Languages')->tabs($tabs)->columnSpanFull();
    }
}
