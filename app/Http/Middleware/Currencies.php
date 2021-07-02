<?php

namespace App\Http\Middleware;
use Closure;

use App\Models\Currency;

class Currencies
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $currencies=Currency::orderBy('order','asc')->get();
/*        dd($currencies);*/
        $request->session()->put('currencies', $currencies);
         return $next($request);
    }
}
