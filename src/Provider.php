<?php

namespace Akaunting\Menu;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\ServiceProvider;

class Provider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/Config/menu.php' => config_path('menu.php'),
            __DIR__ . '/Resources/views' => base_path('resources/views/vendor/akaunting/menu'),
        ], 'menu');

        if (file_exists($file = app_path('Support/menus.php'))) {
            require_once($file);
        }
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->registerHtmlPackage();

        // Scoped: a fresh instance per request / queued job, so menus never
        // leak between users on Octane or long-running workers.
        $this->app->scoped('menu', function ($app) {
            return new Menu($app['view'], $app['config']);
        });

        $this->app->alias('menu', Menu::class);

        $this->mergeConfigFrom(__DIR__ . '/Config/menu.php', 'menu');

        $this->loadViewsFrom(__DIR__ . '/Resources/views', 'menu');
    }

    /**
     * Register the "laravelcollective/html" package when it is installed.
     *
     * The package is no longer required (it is abandoned and does not support
     * Laravel 11+), but apps that still install it keep the HTML/Form aliases.
     */
    private function registerHtmlPackage()
    {
        if (!class_exists('Collective\Html\HtmlServiceProvider')) {
            return;
        }

        $this->app->register('Collective\Html\HtmlServiceProvider');

        $aliases = [
            'HTML' => 'Collective\Html\HtmlFacade',
            'Form' => 'Collective\Html\FormFacade',
        ];

        AliasLoader::getInstance($aliases)->register();
    }
}
