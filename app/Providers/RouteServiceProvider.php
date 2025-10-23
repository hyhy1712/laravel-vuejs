<?php

namespace App\Providers;

use App\Overrides\Router\CustomResourceRegistrar;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Routing\ResourceRegistrar;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Routing\Router;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->app->singleton(ResourceRegistrar::class, function ($app) {
            return new CustomResourceRegistrar($app->make(Router::class));
        });

        Router::macro('apiResourceExtra', function ($name, $controller, $options = []) {
            $only = ['index', 'show', 'store', 'update', 'destroy', 'export', 'import', 'activate', 'deactivate'];

            if (isset($options['except'])) {
                $only = array_diff($only, (array)$options['except']);
            }

            return $this->resource($name, $controller, array_merge([
                'only' => $only,
            ], $options));
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
