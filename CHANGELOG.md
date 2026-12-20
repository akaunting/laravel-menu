# Changelog

## 4.0.1 - Unreleased

### Fixed
- The menu instance is now `scoped` instead of a `singleton`, so menus no longer leak between requests or users on Laravel Octane and long-running queue workers. The facade no longer caches the instance.
- A menu item pointing to a route that does not exist (for example from a disabled module) is now hidden and logged in production instead of breaking the whole page. In debug mode the exception is still thrown.
- Blade view presenters now respect `hideWhen()` and skip hidden items.
- The Tailwind presenter printed the `class` attribute twice; the Argon presenter now merges the item's `class` into the link class as well.

### Added
- `MenuItem::getAttributesExcept(array $keys)` and `MenuItem::hasMissingRoute()`.
- PHP 8.5 in the CI matrix (Laravel 12 and 13).

## 4.0.0 - 2026-12-16

### Breaking changes
- Menu titles are HTML-escaped by default. Wrap titles that intentionally contain HTML in `Illuminate\Support\HtmlString`, or set `menu.escape` to `false`.
- `laravelcollective/html` is no longer installed with this package. Require it yourself if your app uses the `HTML` / `Form` facades (Laravel 9/10 only).
- Presenters must implement `Akaunting\Menu\Presenters\PresenterInterface`; other classes throw `InvalidArgumentException`.

### Added
- Laravel 11, 12 and 13 support (Laravel 9 and 10 are still supported).
- `menu.escape` config option (default `true`).
- `Presenter::itemTitle()`, `Presenter::itemUrl()` and `Presenter::itemId()` helpers for custom presenters.
- `Menu::class` can now be resolved from the container and returns the same singleton as `menu()`.

### Security
- Menu titles, icons, URLs and attributes are now HTML-escaped in every presenter (stored XSS).
- `javascript:`, `vbscript:` and `data:` URLs are replaced with `#`.
- Invalid HTML attribute names are dropped instead of being printed.
- Bindings are inserted literally: binding keys are no longer used as a regular expression, and `$1` / `\1` in binding values are no longer treated as back-references.
- Only classes implementing `PresenterInterface` can be used as presenter.

### Fixed
- Rendering a menu that uses a view presenter returned a `View` object instead of a string, causing a `TypeError` in `Menu::get()`.
- Bindings are now resolved for child items too, and no longer overwrite values changed after the item was created (for example with `order()`).
- `Menu::modify()` no longer calls the callback with `null` when the menu does not exist.
- Undefined style names no longer trigger an "undefined array key" error.
- The Bootstrap 3 nested dropdown view used the wrong variable for the active state.
- Metronic and Zurb presenters no longer depend on the global `Request` alias.
- PHP 8.4 deprecation for an implicitly nullable parameter in `MenuBuilder::whereTitle()`.

### Changed
- `laravelcollective/html` (abandoned) is no longer a dependency; it is registered only if the app installs it.
