<?php

namespace Akaunting\Menu\Tests;

use Akaunting\Menu\Menu;
use Akaunting\Menu\MenuBuilder;
use Akaunting\Menu\MenuItem;
use Akaunting\Menu\Presenters\Admin\Argon;
use Akaunting\Menu\Presenters\Admin\Tailwind;
use Akaunting\Menu\Presenters\Bootstrap3\Navbar;

class PresenterTest extends TestCase
{
    /**
     * @var Menu
     */
    private $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->menu = app(Menu::class);

        $this->app['router']->get('dashboard', ['as' => 'dashboard', 'uses' => function () {
            return '';
        }]);
    }

    private function buildMenu(): void
    {
        $this->menu->create('admin', function (MenuBuilder $menu) {
            $menu->route('dashboard', 'Dashboard', [], 10, ['icon' => 'speed']);
            $menu->dropdown('Sales', function (MenuItem $sub) {
                $sub->url('invoices', 'Invoices', 10, ['class' => 'extra']);
                $sub->dropdown('More', function (MenuItem $sub) {
                    $sub->url('customers', 'Customers');
                });
            }, 20, ['icon' => 'payments']);
            $menu->divider();
            $menu->header('Other');
        });
    }

    public function test_tailwind_renders_the_menu()
    {
        $this->visit('invoices');
        $this->buildMenu();

        $html = $this->menu->get('admin', Tailwind::class);

        $this->assertStringContainsString('href="http://localhost/dashboard"', $html);
        $this->assertStringContainsString('material-icons-outlined text-purple text-2xl">speed</span>', $html);
        $this->assertStringContainsString('<details open>', $html);
        $this->assertStringContainsString('id="navbar-sales"', $html);
        $this->assertStringContainsString('flex items-center text-purple extra', $html);
        $this->assertStringContainsString('active-menu', $html);
        $this->assertStringContainsString('Customers', $html);
    }

    public function test_argon_uses_a_fallback_id_for_titles_without_slug()
    {
        $this->menu->create('admin', function (MenuBuilder $menu) {
            $menu->dropdown('!!!', function (MenuItem $sub) {
                $sub->url('a', 'A');
            });
        });

        $html = $this->menu->get('admin', Argon::class);

        $this->assertDoesNotMatchRegularExpression('/id="navbar-"/', $html);
        $this->assertMatchesRegularExpression('/id="navbar-[a-f0-9]{8}"/', $html);
    }

    public function test_navbar_renders_items_in_order()
    {
        $this->app['config']->set('menu.ordering', true);

        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->url('b', 'Second', 2, []);
            $menu->url('a', 'First', 1, []);
        });

        $html = $this->menu->get('main', Navbar::class);

        $this->assertLessThan(strpos($html, 'Second'), strpos($html, 'First'));
    }

    public function test_style_aliases_select_the_presenter()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->url('a', 'A');
        });

        $this->assertStringContainsString('<ul class="nav nav-tabs">', $this->menu->get('main', 'bs3-nav-tab'));
    }

    public function test_view_presenter_returns_a_string()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->setView('menu::bootstrap3.nav-pills');
            $menu->url('a', 'A');
        });

        $html = $this->menu->get('main');

        $this->assertIsString($html);
        $this->assertStringContainsString('<ul class="nav nav-pills">', $html);
    }

    public function test_bootstrap3_view_renders_nested_dropdowns()
    {
        $this->visit('customers');
        $this->buildMenu();

        $html = (string) $this->menu->instance('admin')->setView('menu::bootstrap3.default')->render();

        $this->assertStringContainsString('dropdown-submenu active', $html);
        $this->assertStringContainsString('http://localhost/customers', $html);
    }
}
