<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locales = array_keys(config('gabacloud.locales'));
        $locale = $request->query('lang');

        if (! is_string($locale) || ! in_array($locale, $locales, true)) {
            $locale = $request->getPreferredLanguage($locales) ?? config('gabacloud.default_locale');
        }

        app()->setLocale($locale);

        $response = $next($request);
        $response->headers->set('Content-Language', $locale);
        $response->headers->set('Vary', 'Accept-Language', false);

        return $response;
    }
}
