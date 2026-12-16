<?php

namespace Akaunting\Menu\Tests;

use Akaunting\Menu\Menu;
use Akaunting\Menu\MenuBuilder;

class MenuTest extends TestCase
{
    /**
     * @var Menu
     */
    private $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->menu = app(Menu::class);
    }

    public function test_it_generates_an_empty_menu()
    {
        $this->menu->create('test', function (MenuBuilder $menu) {
        });

        $expected = <<<TEXT

<ul class="nav navbar-nav">

</ul>

TEXT;

        self::assertEquals(str_replace("\r\n", "\n", $expected), str_replace("\r\n", "\n", $this->menu->get('test')));
    }

    public function test_it_makes_is_an_alias_for_create()
    {
        $this->menu->make('test', function (MenuBuilder $menu) {
        });

        $expected = <<<TEXT

<ul class="nav navbar-nav">

</ul>

TEXT;

        self::assertEquals(str_replace("\r\n", "\n", $expected), str_replace("\r\n", "\n", $this->menu->get('test')));
    }

    public function test_it_render_is_an_alias_of_get()
    {
        $this->menu->make('test', function (MenuBuilder $menu) {
        });

        $expected = <<<TEXT

<ul class="nav navbar-nav">

</ul>

TEXT;

        self::assertEquals(str_replace("\r\n", "\n", $expected), str_replace("\r\n", "\n", $this->menu->render('test')));
    }

    public function test_it_can_get_the_instance_of_a_menu()
    {
        $this->menu->create('test', function (MenuBuilder $menu) {
        });

        $this->assertInstanceOf(MenuBuilder::class, $this->menu->instance('test'));
    }

    public function test_it_can_modify_a_menu_instance()
    {
        $this->menu->create('test', function (MenuBuilder $menu) {
        });

        $this->menu->modify('test', function (MenuBuilder $builder) {
            $builder->url('hello', 'world');
        });

        $this->assertCount(1, $this->menu->instance('test'));
    }

    public function test_it_gets_a_partial_for_dropdown_styles()
    {
        $this->menu->create('test', function (MenuBuilder $menu) {
        });

        $this->assertStringContainsString('.dropdown-submenu', $this->menu->style());
    }

    public function test_it_can_get_all_menus()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
        });
        $this->menu->create('footer', function (MenuBuilder $menu) {
        });

        $this->assertCount(2, $this->menu->all());
    }

    public function test_it_can_count_menus()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
        });
        $this->menu->create('footer', function (MenuBuilder $menu) {
        });

        $this->assertEquals(2, $this->menu->count());
    }

    public function test_it_can_destroy_all_menus()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
        });
        $this->menu->create('footer', function (MenuBuilder $menu) {
        });

        $this->assertCount(2, $this->menu->all());
        $this->menu->destroy();
        $this->assertCount(0, $this->menu->all());
    }

    public function test_the_container_returns_a_single_menu_instance()
    {
        $this->assertSame(app('menu'), app(Menu::class));
        $this->assertSame(app('menu'), menu());
    }

    public function test_modifying_a_missing_menu_does_nothing()
    {
        $called = false;

        $this->menu->modify('missing', function () use (&$called) {
            $called = true;
        });

        $this->assertFalse($called);
    }

    public function test_getting_a_missing_menu_returns_null()
    {
        $this->assertNull($this->menu->get('missing'));
    }
}
