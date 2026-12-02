<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\URL;

class AdminUrlDefaults
{
    public function handle($request, Closure $next)
    {
        URL::defaults(['locale' => 'en']); // sitenin varsayılan dili
        return $next($request);
    }
}
