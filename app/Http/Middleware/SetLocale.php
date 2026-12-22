<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Number;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the locale chosen by the {locale} URL segment, or, on routes without one
 * (Livewire requests, maintenance routes), the visitor's last locale from the session.
 * A localized slug written in another language's words is redirected to this language's.
 */
class SetLocale
{
    public const SESSION_KEY = 'locale';

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $routeSegment = $route?->parameter('locale');

        if (is_string($routeSegment) && Locales::isSupportedSegment($routeSegment)) {
            $segment = $routeSegment;

            if ($request->hasSession()) {
                $request->session()->put(self::SESSION_KEY, $segment);
            }
        } else {
            $sessionSegment = $request->hasSession() ? $request->session()->get(self::SESSION_KEY) : null;
            $segment = Locales::isSupportedSegment($sessionSegment) ? $sessionSegment : Locales::defaultSegment();
        }

        $locale = Locales::localeForSegment($segment);

        App::setLocale($locale);
        Number::useLocale($locale);
        URL::defaults(['locale' => $segment, ...Locales::slugParameters($segment)]);

        // A localized slug in another language's words (/fr/privacy) goes to this language's (/fr/confidentialite).
        foreach (Locales::slugParameters($segment) as $parameter => $slug) {
            if ($route?->hasParameter($parameter) && $route->parameter($parameter) !== $slug) {
                return redirect(Locales::urlForSegment($request, $segment), 301);
            }
        }

        // Fortify's redirects are plain paths in config/fortify.php; give them the current language segment.
        config([
            'fortify.home' => route('dashboard', absolute: false),
            'fortify.redirects.logout' => route('home', absolute: false),
        ]);

        // Controllers and Livewire pages must not receive the locale, or a localized slug, as one of their arguments.
        $route?->forgetParameter('locale');

        foreach (array_keys(Locales::slugParameters($segment)) as $parameter) {
            $route?->forgetParameter($parameter);
        }

        return $next($request);
    }
}
