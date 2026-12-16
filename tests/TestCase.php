<?php

namespace Akaunting\Menu\Tests;

use Akaunting\Menu\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app)
    {
        return [
            Provider::class,
        ];
    }

    /**
     * Set up the environment.
     *
     * @param \Illuminate\Foundation\Application $app
     */
    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('menu', [
            'styles' => [
                'bs3-navbar' => \Akaunting\Menu\Presenters\Bootstrap3\Navbar::class,
                'bs3-navbar-right' => \Akaunting\Menu\Presenters\Bootstrap3\NavbarRight::class,
                'bs3-nav-pills' => \Akaunting\Menu\Presenters\Bootstrap3\NavPills::class,
                'bs3-nav-tab' => \Akaunting\Menu\Presenters\Bootstrap3\NavTab::class,
                'bs3-sidebar' => \Akaunting\Menu\Presenters\Bootstrap3\Sidebar::class,
                'bs3-navmenu' => \Akaunting\Menu\Presenters\Bootstrap3\Nav::class,
            ],

            'ordering' => false,
        ]);
    }

    /**
     * Make the given URI the current request.
     */
    protected function visit(string $uri): void
    {
        $this->app->instance('request', Request::create('http://localhost/' . ltrim($uri, '/')));

        Facade::clearResolvedInstance('request');
    }
}
