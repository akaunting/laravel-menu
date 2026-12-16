<?php

namespace Akaunting\Menu\Tests;

use Akaunting\Menu\Menu;
use Akaunting\Menu\MenuBuilder;
use Akaunting\Menu\MenuItem;
use Akaunting\Menu\Presenters\Admin\Adminlte;
use Akaunting\Menu\Presenters\Admin\Argon;
use Akaunting\Menu\Presenters\Admin\MetronicHorizontal;
use Akaunting\Menu\Presenters\Admin\Tailwind;
use Akaunting\Menu\Presenters\Bootstrap3\Nav;
use Akaunting\Menu\Presenters\Bootstrap3\Navbar;
use Akaunting\Menu\Presenters\Bootstrap3\NavbarRight;
use Akaunting\Menu\Presenters\Bootstrap3\Sidebar;
use Akaunting\Menu\Presenters\Foundation\Zurb;
use Akaunting\Menu\Support\Html;
use Illuminate\Support\HtmlString;
use InvalidArgumentException;

class SecurityTest extends TestCase
{
    private const PAYLOAD = '<script>alert(1)</script>';

    /**
     * @var Menu
     */
    private $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->menu = app(Menu::class);
    }

    private const PRESENTERS = [
        Adminlte::class,
        Argon::class,
        MetronicHorizontal::class,
        Tailwind::class,
        Nav::class,
        Navbar::class,
        NavbarRight::class,
        Sidebar::class,
        Zurb::class,
    ];

    private function buildMaliciousMenu(): void
    {
        $this->menu->create('xss', function (MenuBuilder $menu) {
            $menu->url('home', self::PAYLOAD, 1, ['icon' => '" onmouseover="alert(1)']);
            $menu->header(self::PAYLOAD);
            $menu->url('javascript:alert(1)', 'Bad link', 2, []);
            $menu->dropdown(self::PAYLOAD, function (MenuItem $sub) {
                $sub->url('a', self::PAYLOAD, 1, ['data-x' => '"><script>alert(1)</script>']);
                $sub->dropdown(self::PAYLOAD, function (MenuItem $sub) {
                    $sub->url('b', self::PAYLOAD);
                });
            }, 3, []);
        });
    }

    public function test_presenters_escape_titles_icons_urls_and_attributes()
    {
        $this->buildMaliciousMenu();

        foreach (self::PRESENTERS as $presenter) {
            $html = $this->menu->get('xss', $presenter);

            $this->assertStringNotContainsString('<script>', $html, $presenter);
            $this->assertStringNotContainsString('" onmouseover=', $html, $presenter);
            $this->assertStringNotContainsString('javascript:', $html, $presenter);
        }
    }

    public function test_blade_views_escape_titles_and_urls()
    {
        $this->buildMaliciousMenu();

        $html = (string) $this->menu->instance('xss')->setView('menu::bootstrap3.default')->render();

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('" onmouseover=', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function test_html_string_titles_are_rendered_as_is()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->url('home', new HtmlString('Inbox <span class="badge">3</span>'));
        });

        $html = $this->menu->get('main', Navbar::class);

        $this->assertStringContainsString('Inbox <span class="badge">3</span>', $html);
    }

    public function test_escaping_titles_can_be_disabled_but_attributes_stay_escaped()
    {
        $this->app['config']->set('menu.escape', false);

        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->url('home', 'Inbox <b>3</b>', 1, ['data-x' => '"><script>']);
        });

        $html = $this->menu->get('main', Navbar::class);

        $this->assertStringContainsString('Inbox <b>3</b>', $html);
        $this->assertStringContainsString('data-x="&quot;&gt;&lt;script&gt;"', $html);
    }

    public function test_titles_are_not_double_encoded()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->url('home', 'Sales &amp; Purchases');
        });

        $this->assertStringContainsString('Sales &amp; Purchases', $this->menu->get('main', Navbar::class));
    }

    public function test_unsafe_url_schemes_are_neutralised()
    {
        foreach (['javascript:alert(1)', ' JaVaScRiPt:alert(1)', "java\tscript:alert(1)", 'data:text/html,<script>', 'vbscript:x', '&#106;avascript:alert(1)'] as $url) {
            $item = MenuItem::make(['url' => $url, 'title' => 'x']);

            $this->assertSame('http://localhost/#', $item->getUrl(), $url);
        }

        $this->assertSame('http://localhost/javascript-guide', MenuItem::make(['url' => 'javascript-guide'])->getUrl());
        $this->assertSame('https://example.com/a', MenuItem::make(['url' => 'https://example.com/a'])->getUrl());
    }

    public function test_icon_is_escaped()
    {
        $item = MenuItem::make(['icon' => '" onclick="alert(1)']);

        $this->assertSame('<i class="&quot; onclick=&quot;alert(1)"></i>', $item->getIcon());
        $this->assertSame('<i class="&quot;&gt;"></i>', MenuItem::make([])->getIcon('">'));
    }

    public function test_attribute_builder_is_compatible_and_safe()
    {
        $this->assertSame('', Html::attributes([]));
        $this->assertSame(' my-attr="value"', Html::attributes(['my-attr' => 'value']));
        $this->assertSame(' required', Html::attributes(['required']));
        $this->assertSame(' disabled', Html::attributes(['disabled' => true, 'hidden' => false]));
        $this->assertSame(' value="1"', Html::attributes(['value' => true]));
        $this->assertSame(' class="a b"', Html::attributes(['class' => ['a', 'b']]));
        $this->assertSame(' title="a &amp; b"', Html::attributes(['title' => 'a &amp; b']));
        $this->assertSame(' title="&lt;x&gt; &quot;"', Html::attributes(['title' => '<x> "']));
        $this->assertSame(' @click="open = true"', Html::attributes(['@click' => 'open = true']));
        $this->assertSame(' data-n="0"', Html::attributes(['data-n' => 0, 'skip' => null, 'fn' => function () {
        }]));

        // Invalid attribute names are dropped instead of breaking out of the tag.
        $this->assertSame('', Html::attributes(['"><script>alert(1)</script>' => 'x']));
        $this->assertSame('', Html::attributes(['onclick="alert(1)"']));
    }

    public function test_menu_item_attributes_skip_internal_keys()
    {
        $item = MenuItem::make(['attributes' => [
            'active' => true,
            'inactive' => false,
            'icon' => 'fa',
            'search_keywords' => 'x',
            'target' => '_blank',
        ]]);

        $this->assertSame(' target="_blank"', $item->getAttributes());
    }

    public function test_bindings_are_inserted_literally()
    {
        $builder = new MenuBuilder('main', $this->app['config']);
        $builder->setBindings([
            'id' => '$0 \\1 ${1}',
            'a.b' => 'dot',
            'name' => 'Jane',
        ]);

        $this->assertSame('users/$0 \\1 ${1}/edit', $builder->resolve('users/{id}/edit'));
        $this->assertSame('dot', $builder->resolve('{a.b}'));
        $this->assertSame('Jane-Jane', $builder->resolve('{ name }-{name}'));
        $this->assertSame('{missing}', $builder->resolve('{missing}'));
        $this->assertSame('Jane/{missing}', $builder->resolve('{name}/{missing}'));
        $this->assertSame('{(.*)}', $builder->resolve('{(.*)}'));
    }

    public function test_bindings_are_resolved_for_children()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->dropdown('Account', function (MenuItem $sub) {
                $sub->url('users/{id}', 'User {name}');
            });
        });

        $html = $this->menu->get('main', Navbar::class, ['id' => 5, 'name' => 'Jane']);

        $this->assertStringContainsString('http://localhost/users/5', $html);
        $this->assertStringContainsString('User Jane', $html);
    }

    public function test_bindings_do_not_overwrite_values_changed_after_creation()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->url('users/{id}', 'Users', 5, [])->order(1);
        });

        $builder = $this->menu->instance('main');
        $this->menu->get('main', Navbar::class, ['id' => 7]);

        $this->assertSame(1, $builder->getItems()[0]->order);
        $this->assertSame('users/7', $builder->getItems()[0]->url);
    }

    public function test_arbitrary_classes_cannot_be_used_as_presenter()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->url('home', 'Home');
        });

        $this->expectException(InvalidArgumentException::class);

        $this->menu->get('main', \stdClass::class);
    }

    public function test_unknown_presenter_class_is_rejected()
    {
        $this->menu->create('main', function (MenuBuilder $menu) {
            $menu->url('home', 'Home');
        });

        $this->expectException(InvalidArgumentException::class);

        $this->menu->get('main', 'Not\\A\\Class');
    }
}
