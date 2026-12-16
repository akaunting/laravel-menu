<?php

namespace Akaunting\Menu\Tests;

use Akaunting\Menu\Facade as MenuFacade;
use Akaunting\Menu\Menu;
use Akaunting\Menu\MenuBuilder;
use Akaunting\Menu\MenuItem;
use Akaunting\Menu\Presenters\Admin\Argon;
use Akaunting\Menu\Presenters\Admin\Tailwind;
use Akaunting\Menu\Presenters\Bootstrap3\Navbar;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

class RobustnessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app['router']->get('dashboard', ['as' => 'dashboard', 'uses' => function () {
            return '';
        }]);
    }

    public function test_menus_do_not_leak_between_requests()
    {
        menu()->create('admin', function (MenuBuilder $menu) {
            $menu->url('secret', 'Secret');
        });

        $this->assertTrue(menu()->has('admin'));
        $this->assertTrue(MenuFacade::has('admin'));

        // What Octane and queue workers do between requests / jobs.
        $this->app->forgetScopedInstances();

        $this->assertFalse(menu()->has('admin'));
        $this->assertFalse(MenuFacade::has('admin'));
        $this->assertFalse(app(Menu::class)->has('admin'));
    }

    public function test_the_same_instance_is_used_within_a_request()
    {
        $this->assertSame(menu(), app(Menu::class));
        $this->assertSame(menu(), MenuFacade::getFacadeRoot());
    }

    public function test_items_with_a_missing_route_are_skipped_in_production()
    {
        $this->app['config']->set('app.debug', false);

        menu()->create('admin', function (MenuBuilder $menu) {
            $menu->route('dashboard', 'Dashboard', [], 1, []);
            $menu->route('disabled-module.index', 'Disabled module', [], 2, []);
            $menu->dropdown('Sales', function (MenuItem $sub) {
                $sub->route('disabled-module.child', 'Broken child', [], 1, []);
                $sub->url('invoices', 'Invoices');
            }, 3, []);
        });

        foreach ([Navbar::class, Tailwind::class, Argon::class] as $presenter) {
            $html = menu()->get('admin', $presenter);

            $this->assertStringContainsString('Dashboard', $html, $presenter);
            $this->assertStringContainsString('Invoices', $html, $presenter);
            $this->assertStringNotContainsString('Disabled module', $html, $presenter);
            $this->assertStringNotContainsString('Broken child', $html, $presenter);
        }

        $html = (string) menu()->instance('admin')->setView('menu::bootstrap3.default')->render();

        $this->assertStringContainsString('Dashboard', $html);
        $this->assertStringNotContainsString('Disabled module', $html);
        $this->assertStringNotContainsString('Broken child', $html);
    }

    public function test_a_missing_route_returns_a_placeholder_url_in_production()
    {
        $this->app['config']->set('app.debug', false);

        $item = MenuItem::make(['route' => ['missing.route', []], 'title' => 'x']);

        $this->assertSame('http://localhost/#', $item->getUrl());
        $this->assertFalse($item->isActive());
    }

    public function test_a_missing_route_still_throws_in_debug_mode()
    {
        $this->app['config']->set('app.debug', true);

        menu()->create('admin', function (MenuBuilder $menu) {
            $menu->route('missing.route', 'Broken', [], 1, []);
        });

        $this->expectException(RouteNotFoundException::class);

        menu()->get('admin', Navbar::class);
    }

    public function test_hide_when_is_respected_by_blade_views()
    {
        menu()->create('admin', function (MenuBuilder $menu) {
            $menu->url('visible', 'Visible');
            $menu->url('hidden', 'Hidden item')->hideWhen(function () {
                return true;
            });
        });

        $html = (string) menu()->instance('admin')->setView('menu::bootstrap3.default')->render();

        $this->assertStringContainsString('Visible', $html);
        $this->assertStringNotContainsString('Hidden item', $html);
    }

    public function test_tailwind_does_not_print_the_class_attribute_twice()
    {
        menu()->create('admin', function (MenuBuilder $menu) {
            $menu->url('invoices', 'Invoices', 1, ['class' => 'extra', 'target' => '_blank']);
        });

        $html = menu()->get('admin', Tailwind::class);

        $this->assertSame(1, substr_count($html, 'class="flex items-center text-purple extra'));
        $this->assertStringNotContainsString('class="extra"', $html);
        $this->assertStringContainsString('target="_blank"', $html);
    }

    public function test_argon_merges_the_class_attribute_into_the_link_class()
    {
        menu()->create('admin', function (MenuBuilder $menu) {
            $menu->url('invoices', 'Invoices', 1, ['class' => 'extra', 'target' => '_blank']);
        });

        $html = menu()->get('admin', Argon::class);

        $this->assertStringContainsString('class="nav-link extra"', $html);
        $this->assertStringNotContainsString('class="extra"', $html);
        $this->assertStringContainsString('target="_blank"', $html);
    }

    public function test_attributes_can_exclude_keys()
    {
        $item = MenuItem::make(['attributes' => ['class' => 'a', 'id' => 'b', 'active' => true]]);

        $this->assertSame(' class="a" id="b"', $item->getAttributes());
        $this->assertSame(' id="b"', $item->getAttributesExcept(['class']));
    }
}
