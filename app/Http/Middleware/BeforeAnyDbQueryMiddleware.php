<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\DB;

class BeforeAnyDbQueryMiddleware
{
    /**
     * @param \Illuminate\Http\Request $request
     */
    public function handle($request, \Closure $next)
    {
        DB::enableQueryLog();

        return $next($request);
    }
}
