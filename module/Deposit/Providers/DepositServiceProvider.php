<?php

namespace Module\Deposit\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Factory;

class DepositServiceProvider extends ServiceProvider
{
    /**
     * @var string $moduleName
     */
    protected $moduleName = 'Deposit';

    /**
     * @var string $moduleNameLower
     */
    protected $moduleNameLower = 'deposit';

    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middlewares = [];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [], // Web middlewares
        'api' => [], // Api middlewares
    ];

    /**
     * The application's middleware aliases.
     *
     * Aliases may be used instead of class names to conveniently assign middleware to routes and groups.
     *
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [];

    /**
     * Boot the application events.
     *
     * @return void
     * @throws \Throwable
     */
    public function boot()
    {
        $this->registerConfig();
        $this->registerMiddleware();
        $this->registerTranslations();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(ConsoleServiceProvider::class);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }

    /**
     * Register middlewares.
     *
     * @throws \Throwable
     *
     * @return void
     */
    public function registerMiddleware()
    {
        $appHttpKernel = $this->app->make(\Illuminate\Foundation\Http\Kernel::class);

        foreach ($this->middlewares as $middleware) {
            $appHttpKernel->pushMiddleware($middleware);
        }

        foreach ($this->middlewareGroups as $group => $middlewares) {
            if (!empty($middlewares)) {
                foreach ($middlewares as $middleware) {
                    $appHttpKernel->appendMiddlewareToGroup($group, $middleware);
                }
            }
        }

        if (!empty($this->routeMiddleware)) {
            $existRouteMiddlewares = $this->app['router']->getMiddleware();
            foreach ($this->routeMiddleware as $alias => $middleware) {
                throw_if(
                    isset($existRouteMiddlewares[$alias]),
                    'RuntimeException',
                    'Middleware alias already exists: ' . $alias
                );

                $this->app['router']->aliasMiddleware($alias, $middleware);
            }
        }
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');
        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/config.php'), $this->moduleNameLower
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/' . $this->moduleNameLower);

        $sourcePath = module_path($this->moduleName, 'Resources/views');

        $this->publishes([
            $sourcePath => $viewPath
        ], ['views', $this->moduleNameLower . '-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/' . $this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'Resources/lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'Resources/lang'));
        }
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (\Config::get('view.paths') as $path) {
            if (is_dir($path . '/modules/' . $this->moduleNameLower)) {
                $paths[] = $path . '/modules/' . $this->moduleNameLower;
            }
        }
        return $paths;
    }
}
