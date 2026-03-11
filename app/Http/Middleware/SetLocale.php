<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    protected array $supported = ['fr', 'en'];

    public function handle(Request $request, Closure $next)
    {
        if (Session::has('locale')) {
            // User manually chose a language → honour it
            $locale = Session::get('locale');
        } else {
            // Auto-detect from browser Accept-Language header
            $locale = $this->detectFromBrowser($request);
        }

        if (in_array($locale, $this->supported)) {
            App::setLocale($locale);
        } else {
            App::setLocale('fr'); // default fallback
        }

        return $next($request);
    }

    protected function detectFromBrowser(Request $request): string
    {
        $acceptLanguage = $request->header('Accept-Language', 'fr');

        // Parse "fr-FR,fr;q=0.9,en-US;q=0.8,en;q=0.7"
        $languages = [];
        foreach (explode(',', $acceptLanguage) as $part) {
            $segments = explode(';q=', trim($part));
            $lang     = strtolower(substr(trim($segments[0]), 0, 2));
            $priority = isset($segments[1]) ? (float) $segments[1] : 1.0;
            $languages[$lang] = $priority;
        }

        arsort($languages); // highest priority first

        foreach (array_keys($languages) as $lang) {
            if (in_array($lang, $this->supported)) {
                return $lang;
            }
        }

        return 'fr';
    }
}

