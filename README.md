# Menu and sidebar management package for Laravel

![Downloads](https://img.shields.io/packagist/dt/akaunting/laravel-menu)
![Tests](https://img.shields.io/github/actions/workflow/status/akaunting/laravel-menu/tests.yml?label=tests)
[![StyleCI](https://github.styleci.io/repos/180763610/shield?style=flat&branch=master)](https://styleci.io/repos/180763610)
[![License](https://img.shields.io/github/license/akaunting/laravel-menu)](LICENSE.md)

This package intends to create and manage menus and sidebars for your Laravel app. It ships with ready-to-go presenters and you can create your own ones.

## Requirements

| Laravel | PHP       |
|---------|-----------|
| 9.x     | 8.0 - 8.2 |
| 10.x    | 8.1 - 8.3 |
| 11.x    | 8.2 - 8.4 |
| 12.x    | 8.2 - 8.5 |
| 13.x    | 8.3 - 8.5 |

## Getting Started

### 1. Install

Run the following command:

```bash
composer require akaunting/laravel-menu
```

### 2. Register

Service provider and facade will be registered automatically. If you want to register them manually in `config/app.php`:

```php
Akaunting\Menu\Facade::class,
Akaunting\Menu\Provider::class,
```

### 3. Publish

Publish config file.

```bash
php artisan vendor:publish --tag=menu
```

### 4. Configure

You can change the configuration from `config/menu.php` file

## Security

The built-in presenters and views escape menu titles, icons, URLs and HTML attributes, so menu data coming from users, modules or translations cannot inject HTML or JavaScript. URLs using the `javascript:`, `vbscript:` or `data:` schemes are replaced with `#`.

If you need HTML inside a title (a badge, for example), pass an `Illuminate\Support\HtmlString`; it is printed as-is:

```php
use Illuminate\Support\HtmlString;

$menu->url('inbox', new HtmlString('Inbox <span class="badge">3</span>'));
```

To restore the old behaviour of printing titles without escaping, set `'escape' => false` in `config/menu.php`. URLs, icons and attributes are always escaped.

In production (`app.debug` off), an item whose route is not registered, for example one added by a disabled module, is hidden and logged instead of breaking the page. In debug mode the exception is thrown so you can fix it.

Custom presenters should print titles and URLs through `$this->itemTitle($item)` and `$this->itemUrl($item)`.

## Upgrading from 3.x to 4.0

- `laravelcollective/html` is no longer required. If your app uses the `HTML` or `Form` facades, require `laravelcollective/html` in your own `composer.json` (Laravel 9/10 only); this package still registers it when it is installed.
- Menu titles are now escaped. Wrap titles that intentionally contain HTML in `HtmlString`, or set `menu.escape` to `false`.
- Passing a class that does not implement `Akaunting\Menu\Presenters\PresenterInterface` as presenter now throws an `InvalidArgumentException`.

## Usage

Check out the [wiki](../../wiki) about the usage and further documentation.

## Changelog

Please see [Releases](../../releases) for more information what has changed recently.

## Contributing

Pull requests are more than welcome. You must follow the PSR coding standards.

## Security

Please review [our security policy](https://github.com/akaunting/laravel-menu/security/policy) on how to report security vulnerabilities.

## Credits

- [Denis Duliçi](https://github.com/denisdulici)
- [Cüneyt Şentürk](https://github.com/cuneytsenturk)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [LICENSE](LICENSE.md) for more information.
