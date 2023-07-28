<?php

namespace App\Http\Middleware;

class XSSProtection
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     */
    public function handle($request, \Closure $next)
    {
        $allow_tags = '<b><i><u><li><p><h1><h2><h3><h4><h5><h6><span><strong><em><br><ol>';

        if (!in_array(strtolower($request->method()), ['put', 'post'])) {
            return $next($request);
        }

        $input = $request->all();

        array_walk_recursive($input, function (&$input) use ($allow_tags) {
            $input = strip_tags($input, $allow_tags);
        });

        $request->merge($input);

        return $next($request);
    }
}
