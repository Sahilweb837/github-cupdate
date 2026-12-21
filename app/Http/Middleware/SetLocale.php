<?php

namespace App\Http\Middleware;

use App\Support\LocaleHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(LocaleHelper::languages());
        $requested = $request->session()->get('cupdate_lang') ?? $request->cookie('cupdate_lang');

        if (is_string($requested) && in_array(strtolower($requested), $supported, true)) {
            app()->setLocale(strtolower($requested));
        }

        return $next($request);
    }
}
