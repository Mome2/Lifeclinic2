<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('lang')) {
            $locale = $request->get('lang');

            // Validate locale
            if (in_array($locale, ['en', 'ar'])) {
                Session::put('locale', $locale);
            }
        }

        // Set locale from session, default to 'en'
        $locale = Session::get('locale', config('app.locale', 'ar'));
        App::setLocale($locale);
        return $next($request);
    }
}
