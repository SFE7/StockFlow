<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const DEFAULT_LOCALE = 'ar_TN';

    public const SUPPORTED = ['ar_TN', 'ar', 'fr', 'en'];

    public const RTL_LOCALES = ['ar_TN', 'ar'];

    public const COOKIE_NAME = 'stockflow_locale';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;

        if ($request->user() && in_array($request->user()->locale, self::SUPPORTED, true)) {
            $locale = $request->user()->locale;
        } else {
            $cookieLocale = $request->cookie(self::COOKIE_NAME);
            if (is_string($cookieLocale) && in_array($cookieLocale, self::SUPPORTED, true)) {
                $locale = $cookieLocale;
            }
        }

        // First-time visitors default to Tunisian Arabic (never overridden by browser Accept-Language)
        $resolved = $locale ?? self::DEFAULT_LOCALE;
        if (! in_array($resolved, self::SUPPORTED, true)) {
            $resolved = self::DEFAULT_LOCALE;
        }

        App::setLocale($resolved);

        // Missing Tunisian keys fall back to Standard Arabic
        App::setFallbackLocale($resolved === 'ar_TN' ? 'ar' : 'en');

        Carbon::setLocale($resolved === 'ar_TN' ? 'ar' : $resolved);

        return $next($request);
    }
}
