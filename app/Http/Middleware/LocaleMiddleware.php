<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LocaleMiddleware
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Closure  $next
	 * @return mixed
	 */
	public function handle(Request $request, Closure $next)
	{
		/*
         * If esta a true el valor de la variable status que tenemos en locale.php
         */
		if (config('locale.status')) {
            $locale = $request->cookie('locale') ?? config('app.locale');
            if ($locale &&
			 	in_array($locale, array_keys(config('locale.languages')))) {
				/*
                 * Establece el locale de Laravel
                 */
				app()->setLocale($locale);

				setlocale(LC_TIME, config('locale.languages')[$locale][1]);

				Carbon::setLocale(config('locale.languages')[$locale][0]);


				if (config('locale.languages')[$locale][2]) {
					session(['lang-rtl' => true]);
				} else {
					session()->forget('lang-rtl');
				}
			}
		}
		return $next($request);
	}
}
