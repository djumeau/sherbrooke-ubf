<?php

namespace App\Http\Controllers;

use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Sends an address without a language segment (/login, /dashboard) to the same page
 * in the visitor's current language (/fr/login), when that page exists.
 */
class RedirectToLocalizedUrlController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        abort_if(Locales::isSupportedSegment($request->segment(1)), 404);

        $localizedUrl = Locales::urlForSegment($request, Locales::segmentForLocale(App::getLocale()));

        abort_unless($this->matchesAPage($localizedUrl), 404);

        return redirect($localizedUrl);
    }

    private function matchesAPage(string $url): bool
    {
        try {
            return ! Route::getRoutes()->match(Request::create($url))->isFallback;
        } catch (HttpException) {
            return false;
        }
    }
}
