<?php

namespace Akaunting\Menu\Presenters\Admin;

use Akaunting\Menu\Presenters\Presenter;
use Akaunting\Menu\Support\Html;

class Tailwind extends Presenter
{
    /**
     * {@inheritdoc }.
     */
    public function getOpenTagWrapper()
    {
        return PHP_EOL . '<div class="navbar-inner">
            <!-- Collapse -->
            <div id="sidenav-collapse-main">
                <!-- Nav items -->
                <ul class="flex flex-col justify-center">' . PHP_EOL;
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
        return '<li class="group relative pb-2.5 text-sm">
                    <a class="' . $this->getClass($item) . '' . $this->getActiveState($item) . '" href="' . $this->itemUrl($item) . '" ' . $item->getAttributesExcept(['class']) . '>
                        ' . $this->getIcon($item) . '
                        ' . $this->itemTitle($item) . '
                        <span class="bg-purple absolute h-5 -right-5 rounded-tl-lg rounded-bl-lg opacity-0 group-hover:opacity-100 transition-all pointer-events-none" style="width: 5px;"></span>
                    </a>
                </li>'
                . PHP_EOL;
    }

    /**
     * {@inheritdoc }.
     */
    public function getActiveState($item, $state = 'active-menu')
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
    public function getActiveStateOnChild($item, $state = 'open')
    {
        return $item->hasActiveOnChild() ? $state : '';
    }

    /**
     * Get active state on child items.
     *
     * @param $item
     * @param string $state
     *
     * @return null|string
     */
    public function getShowStateOnChild($item, $state = 'open')
    {
        return $item->hasActiveOnChild() ? $state : ' ';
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

        return '
        <details ' . $this->getActiveStateOnChild($item) . '>
            <summary class="block" href="#navbar-' . $id . '">
                <div class="relative pb-2.5 flex items-center cursor-pointer text-purple text-sm">
                    ' . $this->getIcon($item) . '
                    ' . $this->itemTitle($item) . '
                    ' . $this->getChevron($item) . '
                </div>
            </summary>
            <div class="mt-2 ml-8 menu__submenu" id="navbar-' . $id . '">
                <ul class="relative pb-2.5">
                    ' . $this->getChildMenuItems($item) . '
                </ul>
            </div>
        </details>'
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

        return '<details class="relative" ' . $this->getActiveStateOnChild($item) . '>
                    <summary class="' . $this->getClass($item) . '" href="#navbar-' . $id . '" aria-controls="navbar-' . $id . '">
                        <div class="pb-2.5 flex items-center cursor-pointer text-purple text-sm ' . $this->getActiveState($item) . '">
                            ' . $this->getIcon($item) . '
                            ' . $this->itemTitle($item) . '
                            <span class="bg-purple absolute h-5 -right-5 rounded-tl-lg rounded-bl-lg opacity-0 group-hover:opacity-100 transition-all pointer-events-none" style="width: 5px;"></span>
                            ' . $this->getChevron($item) . '
                        </div>
                    </summary>
                    <div class="mt-2 ml-8 menu__submenu' . $this->getShowStateOnChild($item) . '" id="navbar-' . $id . '">
                        <ul class="relative pb-2.5">
                            ' . $this->getChildMenuItems($item) . '
                        </ul>
                    </div>
                </details>'
        . PHP_EOL;
    }

    public function iconState($item, $state = '')
    {
        return $item->isActive() ? $state : '-outlined';
    }

    public function iconChildState($item, $state = '')
    {
        return $item->hasActiveOnChild() ? $state : '-outlined';
    }

    public function getClass($item)
    {
        $class = 'flex items-center text-purple';

        $attributes = $item->attributes;

        if (!empty($attributes['class'])) {
            $class .= ' ' . Html::attribute(is_array($attributes['class']) ? implode(' ', $attributes['class']) : $attributes['class']);
        }

        return $class;
    }

    public function getIcon($item)
    {
        if (empty($item->icon)) {
            return '';
        }

        $state = empty($item->getChilds()) ? $this->iconState($item) : $this->iconChildState($item);

        return '<div class="w-8 h-8 flex items-center justify-center">
                    <span class="material-icons' . $state . ' text-purple text-2xl">' . Html::attribute($item->icon) . '</span>
                </div>' . PHP_EOL;
    }

    public function getChevron($item)
    {
        $state = $this->chevronState($item);

        return '<span class="material-icons text-purple absolute ltr:-right-1.5 rtl:-left-1.5 transform transition-all">expand' . $state . '</span>' . PHP_EOL;
    }

    public function chevronState($item, $state = '_less')
    {
        return $item->hasActiveOnChild() ? $state : '_more';
    }
}
