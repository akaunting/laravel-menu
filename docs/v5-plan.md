# laravel-menu 5.0 plan

Status: **parked**. Nothing here is scheduled yet. 4.x (currently 4.0.1) is secure and supported; 5.0 is about long-term maintainability, not urgent fixes.

## Why 5.0

After 4.0/4.0.1 the package is secure, up to date (Laravel 9–13, PHP 8.0–8.5) and well tested in CI. What is left is design debt that cannot be fixed without breaking the public API:

| Area | Score after 4.0.1 | Target |
|---|---|---|
| Security | 9/10 | 9/10 |
| Compatibility | 9/10 | 10/10 |
| CI / process | 9/10 | 10/10 |
| Robustness | 8/10 | 9/10 |
| Tests | 7/10 | 9/10 |
| Code quality / design | 5/10 | 9/10 |
| Documentation | 5/10 | 9/10 |

## Goals

1. A typed, predictable public API.
2. HTML produced by Blade views, not PHP string concatenation.
3. One shared presenter base, no copy-pasted logic.
4. Documentation that lives in the repo and matches the code.
5. Measured test coverage and enforced code style.

## Non-goals

- Changing how menus are defined conceptually (`menu()->create()`, builders, items, presenters stay).
- Supporting Laravel versions that are end-of-life when 5.0 ships.

---

## Workstreams

### 1. Typed public API

- `declare(strict_types=1)` in every file.
- Native parameter, return and property types on `Menu`, `MenuBuilder`, `MenuItem`, `PresenterInterface` and the presenters. Remove docblocks that only repeat types.
- Replace the `func_num_args()` overloads, which change the meaning of the third or fourth argument depending on how many arguments are passed:
  - `MenuBuilder::url()`, `route()`, `dropdown()` (src/MenuBuilder.php)
  - `MenuItem::url()`, `route()`, `dropdown()` (src/MenuItem.php)

  Proposed signatures (named arguments make call sites readable):

  ```php
  public function url(string $url, string|Htmlable $title, array $attributes = [], ?int $order = null, ?string $fragment = null): MenuItem
  public function route(string $name, string|Htmlable $title, array $parameters = [], array $attributes = [], ?int $order = null, ?string $fragment = null): MenuItem
  public function dropdown(string|Htmlable $title, Closure $callback, array $attributes = [], ?int $order = null): MenuItem
  ```

- Remove `MenuItem::__get()` magic. Expose typed public read-only properties or getters (`title()`, `url()`, `children()` …).
- Rename `getChilds()` / `hasChilds()` to `getChildren()` / `hasChildren()` (keep the old names as deprecated aliases in the last 4.x release).
- Make `addDivider()` / `addHeader()` return types consistent between `MenuBuilder` and `MenuItem`.

### 2. Presenters as Blade views

- Each presenter becomes a set of Blade views (`menu::tailwind.menu`, `menu::tailwind.item`, …) plus a thin PHP class for state helpers. Escaping is then done by Blade (`{{ }}`), and apps can override markup with `vendor:publish`.
- Keep `PresenterInterface` for fully custom presenters, but make the view-based presenter the default path.
- Fix the known Tailwind class bug: `getClass()` and `getActiveState()` are concatenated without a space (`text-purpleactive-menu`). Decide the intended active styling together with Akaunting's sidebar before changing it.
- Make the inline `style="width: 5px"` and `Menu::style()` CSP-friendly (classes instead of inline styles).

### 3. Shared presenter base

- Move the duplicated `getActiveState()`, `getActiveStateOnChild()`, `getMultiLevelDropdownWrapper()` logic into the base presenter.
- Retire or extract the outdated presenters: Bootstrap 3 and Metronic (and possibly Zurb). Options: separate `akaunting/laravel-menu-presenters` package, or remove with a migration note.
- Consider a Bootstrap 5 presenter if there is demand.

### 4. Robustness

- An exception thrown inside a `hideWhen()` or `active` callback currently breaks the whole menu. In production, catch it, log it and treat the item as hidden/inactive (same approach as missing routes in 4.0.1); rethrow in debug mode.
- Decide whether `menu.home_urls` and `menu.ordering` should move to builder options.

### 5. Documentation

- Move the GitHub wiki content into `docs/` (installation, defining menus, presenters, active state, bindings, ordering, security, custom presenters) and update it for 4.x/5.0 (`HtmlString`, `menu.escape`, `itemTitle()`, missing-route behaviour).
- `docs/upgrade-5.0.md` with every breaking change and a before/after example.

### 6. Tooling

- Code coverage in CI (target ≥ 90% lines) with a badge.
- Automated code style check in CI (Laravel Pint, PSR-12) replacing StyleCI.
- PHPStan level 8 (currently 5).

---

## Backward-compatibility strategy

1. **Last 4.x minor (4.1):** add the new method names and signatures alongside the old ones, mark the old ones `@deprecated`, and trigger `E_USER_DEPRECATED` from the `func_num_args()` branches. Apps can migrate gradually.
2. **5.0:** remove the deprecated paths and ship the typed API and view-based presenters.
3. Akaunting core moves to 5.0 only after its menus (admin, settings, profile, new) render identically.

## Acceptance criteria for 5.0

- All CI jobs green on every supported Laravel/PHP combination.
- PHPStan level 8 with no baseline; coverage ≥ 90%.
- Every 4.x security test still passes.
- Akaunting admin menu renders the same before and after (visual check of active, nested and hidden items).
- `docs/` covers every public method; the wiki links to it.

## Open questions

- Which Laravel versions will still be supported when 5.0 ships (likely 12+ and PHP 8.2+)?
- Remove Bootstrap 3 / Metronic / Zurb, or move them to a separate package?
- Should `menu.escape = false` (legacy unescaped titles) survive in 5.0?
