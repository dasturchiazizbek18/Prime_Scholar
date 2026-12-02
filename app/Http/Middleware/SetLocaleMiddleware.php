<?php

namespace App\Http\Middleware;

use App\Services\LocaleService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('ps_locale', Auth::user()?->locale ?? 'uz');
        if (!array_key_exists($locale, LocaleService::SUPPORTED)) {
            $locale = 'uz';
        }
        App::setLocale($locale);

        return $next($request);
    }
}
