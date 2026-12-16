<?php

namespace Akaunting\Menu\Presenters\Admin;

use Akaunting\Menu\Presenters\Presenter;
use Akaunting\Menu\Support\Html;

class Argon extends Presenter
{
    /**
     * {@inheritdoc }.
     */
    public function getOpenTagWrapper()
    {
        return PHP_EOL . '<div class="navbar-inner">
            <!-- Collapse -->
            <div class="collapse navbar-collapse" id="sidenav-collapse-main">
                <!-- Nav items -->
                <ul class="navbar-nav">' . PHP_EOL;
    }

    /**
     * {@inheritdoc }.
     */
    public function getCloseTagWrapper()
    {
        return PHP_EOL . '</ul>
            </div>
        </div>' . PHP_EOL;
    }

    /**
     * {@inheritdoc }.
     */
    public function getMenuWithoutDropdownWrapper($item)
    {
        $html = '<li class="nav-item">';
        $html .= '  <a class="nav-link' . $this->getActiveState($item) . $this->getExtraClass($item) . '" href="' . $this->itemUrl($item) . '" ' . $item->getAttributesExcept(['class']) . '>';
        $html .=      $item->getIcon();
        $html .= '    <span class="nav-link-text">' . $this->itemTitle($item) . '</span>';
        $html .= '  </a>';
        $html .= '</li>' . PHP_EOL;

        return $html;
    }

    /**
     * Get the "class" attribute of the item, merged into the link class.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function getExtraClass($item)
    {
        $class = is_array($item->attributes) ? ($item->attributes['class'] ?? null) : null;

        if (empty($class)) {
            return '';
        }

        return ' ' . Html::attribute(is_array($class) ? implode(' ', $class) : $class);
    }

    /**
     * {@inheritdoc }.
     */
    public function getActiveState($item, $state = ' active')
    {
        return $item->isActive() ? $state : '';
    }

    /**
     * Get active state on child items.
     *
     * @param $item
     * @param string $state
     *
     * @return null|string
     */
    public function getActiveStateOnChild($item, $state = ' active show')
    {
        return $item->hasActiveOnChild() ? $state : null;
    }

    /**
     * Get active state on child items.
     *
     * @param $item
     * @param string $state
     *
     * @return null|string
     */
    public function getShowStateOnChild($item, $state = ' show')
    {
        return $item->hasActiveOnChild() ? $state : null;
    }

    /**
     * {@inheritdoc }.
     */
    public function getDividerWrapper()
    {
        return '<hr class="my-3">';
    }

    /**
     * {@inheritdoc }.
     */
    public function getHeaderWrapper($item)
    {
        return '<h6 class="navbar-heading p-0 text-muted">' . $this->itemTitle($item) . '</h6>';
    }

    /**
     * {@inheritdoc }.
     */
    public function getMenuWithDropDownWrapper($item)
    {
        $id = $this->itemId($item);

        return '<li class="nav-item">
    <a class="nav-link' . $this->getActiveStateOnChild($item) . '" href="#navbar-' . $id . '" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-' . $id . '">
        ' . $item->getIcon() . '
        <span class="nav-link-text">' . $this->itemTitle($item) . '</span>
    </a>
    <div class="collapse' . $this->getShowStateOnChild($item) . '" id="navbar-' . $id . '">
        <ul class="nav nav-sm flex-column">
            ' . $this->getChildMenuItems($item) . '
        </ul>
    </div>
</li>'
        . PHP_EOL;
    }

    /**
     * Get multilevel menu wrapper.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function getMultiLevelDropdownWrapper($item)
    {
        $id = $this->itemId($item);

        return '<li class="nav-item">
    <a class="nav-link' . $this->getActiveState($item) . '" href="#navbar-' . $id . '" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="navbar-' . $id . '">
        ' . $item->getIcon() . '
        <span class="nav-link-text">' . $this->itemTitle($item) . '</span>
    </a>
    <div class="collapse' . $this->getShowStateOnChild($item) . '" id="navbar-' . $id . '">
        <ul class="nav nav-sm flex-column">
            ' . $this->getChildMenuItems($item) . '
        </ul>
    </div>
</li>'
        . PHP_EOL;
    }
}
