<?php

namespace Module\Recruitment\Providers;

use Illuminate\Console\Command;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

class RecruitmentServiceProvider extends ServiceProvider
{
    /**
     * @var string
     */
    protected $moduleName = 'Recruitment';

    /**
     * @var string
     */
    protected $moduleNameLower = 'recruitment';

    /**
     * The module namespace.
     *
     * @var string
     */
    protected $moduleNamespace = 'Module\\Recruitment\\';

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
    protected $middlewareAliases = [
        'check_device_id' => \Module\Recruitment\Http\Middleware\CheckDeviceIdOnRequest::class,
    ];

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
    }

    /**
     * Boot the application events.
     *
     * @throws \Throwable
     *
     * @return void
     */
    public function boot()
    {
        $this->registerConfig();
        $this->registerProviders();
        $this->registerCommand();
        $this->registerMiddleware();
        $this->registerTranslations();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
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
            module_path($this->moduleName, 'Config/config.php'),
            $this->moduleNameLower
        );
    }

    /**
     * Register service providers.
     */
    protected function registerProviders(): void
    {
        foreach (config($this->moduleNameLower . '.providers', []) as $provider) {
            $this->app->register($provider);
        }

        foreach (config($this->moduleNameLower . '.aliases', []) as $alias => $class) {
            $this->app->alias($class, $alias);
        }
    }

    /**
     * Register the Artisan commands.
     */
    protected function registerCommand(): void
    {
        $commandDir = module_path($this->moduleName, 'Console/Commands');
        if ($this->app->runningInConsole() && file_exists($commandDir)) {
            foreach ((new Finder())->in($commandDir)->files() as $command) {
                /** @var SplFileInfo $command */
                $command = $this->moduleNamespace.str_replace(
                    ['/', '.php'],
                    ['\\', ''],
                    Str::after($command->getRealPath(), realpath(module_path($this->moduleName)).DIRECTORY_SEPARATOR)
                );

                if (is_subclass_of($command, Command::class)) {
                    $this->commands($command);
                }
            }
        }
    }

    /**
     * Register middlewares.
     *
     * @throws \Throwable
     */
    public function registerMiddleware(): void
    {
        Event::listen(RouteMatched::class, function () {
            if (!empty($this->middlewares)) {
                $appHttpKernel = $this->app->make(\Illuminate\Foundation\Http\Kernel::class);
                foreach ($this->middlewares as $middleware) {
                    $appHttpKernel->pushMiddleware($middleware);
                }
            }

            foreach ($this->middlewareGroups as $group => $middlewares) {
                if (!empty($middlewares)) {
                    foreach ($middlewares as $middleware) {
                        $this->app['router']->pushMiddlewareToGroup($group, $middleware);
                    }
                }
            }

            if (!empty($this->middlewareAliases)) {
                $existRouteMiddlewares = $this->app['router']->getMiddleware();
                foreach ($this->middlewareAliases as $alias => $middleware) {
                    throw_if(
                        isset($existRouteMiddlewares[$alias]),
                        'RuntimeException',
                        'Middleware alias already exists: ' . $alias
                    );

                    $this->app['router']->aliasMiddleware($alias, $middleware);
                }
            }
        });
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
            $sourcePath => $viewPath,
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
