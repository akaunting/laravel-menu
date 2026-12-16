<?php

namespace Akaunting\Menu\Presenters\Foundation;

use Akaunting\Menu\Presenters\Presenter;
use Illuminate\Support\Facades\Request;

class Zurb extends Presenter
{
    /**
     * {@inheritdoc }
     */
    public function getOpenTagWrapper()
    {
        return  PHP_EOL . '<nav class="custom-main">
        <ul class="dropdown menu" data-dropdown-menu>' . PHP_EOL;
    }

    /**
     * {@inheritdoc }
     */
    public function getCloseTagWrapper()
    {
        return  PHP_EOL . '</ul></nav>' . PHP_EOL;
    }

    /**
     * {@inheritdoc }
     */
    public function getMenuWithoutDropdownWrapper($item)
    {
        return '<li' . $this->getActiveState($item) . '><a href="' . $this->itemUrl($item) . '">' . $this->itemTitle($item) . '</a></li>';
    }

    /**
     * {@inheritdoc }
     */
    public function getActiveState($item)
    {
        return Request::is($item->getRequest()) ? ' class="is-active"' : null;
    }

    /**
     * {@inheritdoc }
     */
    public function getDividerWrapper()
    {
        return '<li class="divider"></li>';
    }

    /**
     * {@inheritdoc }
     */
    public function getMenuWithDropDownWrapper($item)
    {
        return '<li class="dropdown dropdown-primary">
                    <a class="dropdown-toggle" href="#">' . $this->itemTitle($item) . '</a>
                    <ul class="menu">
                      ' . $this->getChildMenuItems($item) . '
                    </ul>
                </li>' . PHP_EOL;
    }


    /**
     * {@inheritdoc }
     */
    public function getMultiLevelDropdownWrapper($item)
    {
        return '<li>
                  <a href="#">' . $this->itemTitle($item) . '</a>
                  <ul class="menu">
                    ' . $this->getChildMenuItems($item) . '
                  </ul>
                </li>' . PHP_EOL;
    }
}
