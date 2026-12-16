<?php

namespace Akaunting\Menu\Presenters;

use Akaunting\Menu\MenuItem;
use Akaunting\Menu\Support\Html;
use Illuminate\Support\Str;

abstract class Presenter implements PresenterInterface
{
    /**
     * Get open tag wrapper.
     *
     * @return string
     */
    public function getOpenTagWrapper()
    {
        return '';
    }

    /**
     * Get close tag wrapper.
     *
     * @return string
     */
    public function getCloseTagWrapper()
    {
        return '';
    }

    /**
     * Get menu tag without dropdown wrapper.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function getMenuWithoutDropdownWrapper($item)
    {
        return '';
    }

    /**
     * Get divider tag wrapper.
     *
     * @return string
     */
    public function getDividerWrapper()
    {
        return '';
    }

    /**
     * Get header dropdown tag wrapper.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function getHeaderWrapper($item)
    {
        return '';
    }

    /**
     * Get menu tag with dropdown wrapper.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function getMenuWithDropDownWrapper($item)
    {
        return '';
    }

    /**
     * Get multi level dropdown menu wrapper.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function getMultiLevelDropdownWrapper($item)
    {
        return '';
    }

    /**
     * Get the escaped title of the item, safe to print as HTML text.
     *
     * Titles given as Htmlable (e.g. HtmlString) are printed as-is.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function itemTitle($item)
    {
        return Html::escape($item->title);
    }

    /**
     * Get the escaped URL of the item, safe to print inside an href attribute.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function itemUrl($item)
    {
        return Html::attribute($item->getUrl());
    }

    /**
     * Get a DOM id built from the item title.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function itemId($item)
    {
        $title = $item->title;
        $title = $title instanceof \Illuminate\Contracts\Support\Htmlable ? strip_tags($title->toHtml()) : (string) $title;

        $id = Str::slug($title);

        return $id !== '' ? $id : substr(md5($title . spl_object_id($item)), 0, 8);
    }

    /**
     * Get child menu items.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string
     */
    public function getChildMenuItems(MenuItem $item)
    {
        $results = '';
        foreach ($item->getChilds() as $child) {
            if ($child->hidden()) {
                continue;
            }

            if ($child->hasSubMenu()) {
                $results .= $this->getMultiLevelDropdownWrapper($child);
            } elseif ($child->isHeader()) {
                $results .= $this->getHeaderWrapper($child);
            } elseif ($child->isDivider()) {
                $results .= $this->getDividerWrapper();
            } else {
                $results .= $this->getMenuWithoutDropdownWrapper($child);
            }
        }

        return $results;
    }
}
