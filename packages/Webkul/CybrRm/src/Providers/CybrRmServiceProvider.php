<?php

namespace Webkul\CybrRm\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Webkul\CybrRm\Http\Middleware\EnsureAgentToken;

class CybrRmServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the CYBR-RM package.
     */
    public function boot(Router $router): void
    {
        $router->aliasMiddleware('cybr-rm-agent', EnsureAgentToken::class);

        $this->loadRoutesFrom(__DIR__.'/../Routes/admin.php');
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'cybr-rm');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'cybr-rm');

        $this->app->register(ModuleServiceProvider::class);
    }

    /**
     * Register package configuration.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(dirname(__DIR__).'/Config/cybr-rm.php', 'cybr-rm');
        $this->mergeConfigFrom(dirname(__DIR__).'/Config/evidence.php', 'cybr-rm-evidence');
        $this->mergeConfigFrom(dirname(__DIR__).'/Config/menu.php', 'menu.admin');
        $this->mergeConfigFrom(dirname(__DIR__).'/Config/acl.php', 'acl');
    }
}
