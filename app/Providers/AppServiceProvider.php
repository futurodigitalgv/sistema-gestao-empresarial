<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $router = $this->app['router'];
        
        // Registrar middlewares customizados
        $router->aliasMiddleware('credencial.ativo', \App\Http\Middleware\CredencialAtivaMiddleware::class);
        $router->aliasMiddleware('module.permission', \App\Http\Middleware\ModulePermissionMiddleware::class);
    }
}
