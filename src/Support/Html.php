<?php

namespace Akaunting\Menu\Support;

use Closure;
use Illuminate\Contracts\Support\Htmlable;

class Html
{
    /**
     * URL schemes that can execute script when used in an href.
     *
     * @var array
     */
    protected static $unsafeSchemes = ['javascript', 'vbscript', 'data'];

    /**
     * Determine whether output should be escaped (config: menu.escape).
     */
    public static function shouldEscape(): bool
    {
        if (!function_exists('app') || !app()->bound('config')) {
            return true;
        }

        return (bool) app('config')->get('menu.escape', true);
    }

    /**
     * Escape a value for HTML output.
     *
     * Htmlable values (e.g. HtmlString) are trusted and returned as-is.
     * When "menu.escape" is false, strings are returned unescaped (legacy behaviour).
     *
     * @param mixed $value
     */
    public static function escape($value): string
    {
        if ($value instanceof Htmlable) {
            return $value->toHtml();
        }

        if (is_null($value) || $value instanceof Closure || is_array($value)) {
            return '';
        }

        if (is_object($value) && !method_exists($value, '__toString')) {
            return '';
        }

        $value = (string) $value;

        if (!static::shouldEscape()) {
            return $value;
        }

        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
    }

    /**
     * Escape a value that is always placed inside an HTML attribute.
     *
     * Unlike escape(), this ignores the "menu.escape" switch: an unescaped
     * quote inside an attribute can never be intended.
     *
     * @param mixed $value
     */
    public static function attribute($value): string
    {
        if ($value instanceof Htmlable) {
            $value = $value->toHtml();
        }

        if (is_null($value) || $value instanceof Closure || is_array($value)) {
            return '';
        }

        if (is_object($value) && !method_exists($value, '__toString')) {
            return '';
        }

        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
    }

    /**
     * Determine whether the given URL uses a scheme that can run script.
     *
     * @param mixed $url
     */
    public static function isUnsafeUrl($url): bool
    {
        if (!is_string($url) || $url === '') {
            return false;
        }

        // Browsers ignore control characters and whitespace inside the scheme.
        $normalized = strtolower(preg_replace('/[\x00-\x20\x7F]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        foreach (static::$unsafeSchemes as $scheme) {
            if (strpos($normalized, $scheme . ':') === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Build an HTML attribute string from an array.
     *
     * Compatible with Collective\Html\HtmlBuilder::attributes(), but every value
     * is escaped and invalid attribute names are dropped.
     */
    public static function attributes($attributes): string
    {
        $html = [];

        foreach ((array) $attributes as $key => $value) {
            $element = static::attributeElement($key, $value);

            if (!is_null($element) && $element !== '') {
                $html[] = $element;
            }
        }

        return count($html) > 0 ? ' ' . implode(' ', $html) : '';
    }

    /**
     * Build a single attribute element.
     *
     * @param string|int $key
     * @param mixed      $value
     */
    protected static function attributeElement($key, $value): ?string
    {
        // Numeric keys: ['required'] => required
        if (is_numeric($key)) {
            return is_string($value) && static::isValidName($value) ? $value : null;
        }

        if (!static::isValidName((string) $key)) {
            return null;
        }

        if ($value instanceof Closure) {
            return null;
        }

        // Boolean attributes are rendered as HTML properties.
        if (is_bool($value) && $key !== 'value') {
            return $value ? $key : null;
        }

        if (is_array($value)) {
            if ($key !== 'class') {
                return null;
            }

            $value = implode(' ', array_filter($value, 'is_scalar'));
        }

        if (is_null($value)) {
            return null;
        }

        if (is_object($value) && !($value instanceof Htmlable) && !method_exists($value, '__toString')) {
            return null;
        }

        return $key . '="' . static::attribute($value) . '"';
    }

    /**
     * Determine whether the given string is a safe attribute name.
     */
    protected static function isValidName(string $name): bool
    {
        return (bool) preg_match('/^[A-Za-z_:@][A-Za-z0-9_:.@-]*$/', $name);
    }
}
