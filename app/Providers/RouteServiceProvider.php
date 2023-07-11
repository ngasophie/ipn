<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers\Api';

    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            $config  = config('ratelimit.api');
            $limitBy = $request->header('Authorization', $request->ip());

            return match ($config['unit'] ?? null) {
                'hour'  => Limit::perHour($config['limit'], $config['time'])->by($limitBy),
                'day'   => Limit::perDay($config['limit'], $config['time'])->by($limitBy),
                default => Limit::perMinutes($config['time'], $config['limit'])->by($limitBy),
            };
        });

        RateLimiter::for('external-api', function (Request $request) {
            $config  = config('ratelimit.external-api');
            $limitBy = $request->bearerToken() ?: $request->ip();

            return match ($config['unit'] ?? null) {
                'hour'  => Limit::perHour($config['limit'], $config['time'])->by($limitBy),
                'day'   => Limit::perDay($config['limit'], $config['time'])->by($limitBy),
                default => Limit::perMinutes($config['time'], $config['limit'])->by($limitBy),
            };
        });
    }
}
