<?php
declare(strict_types=1);

namespace Material\Styles\Controls;

/**
 * Stub generated from .NET type Material.Styles.Controls.NavigationDrawer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class NavigationDrawer extends \Avalonia\Controls\ContentControl
{
    /**
     * @var \Avalonia\Thickness
     */
    public $ContentMargin;

    /**
     * @var \System\Object
     */
    public $LeftDrawerContent;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     */
    public $LeftDrawerContentTemplate;

    /**
     * @var bool
     */
    public $LeftDrawerOpened;

    /**
     * @var float
     */
    public $LeftDrawerWidth;

    /**
     * @var \System\Object
     */
    public $RightDrawerContent;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     */
    public $RightDrawerContentTemplate;

    /**
     * @var bool
     */
    public $RightDrawerOpened;

    /**
     * @var float
     */
    public $RightDrawerWidth;

    /**
     * @param bool $isLeftDrawer
     * @return void
     */
    public function OptionalCloseDrawer($isLeftDrawer = null) {}

    /**
     * @return void
     */
    public function OptionalCloseLeftDrawer() {}

    /**
     * @return void
     */
    public function OptionalCloseRightDrawer() {}

    /**
     * @return void
     */
    public function SwitchLeftDrawerOpened() {}

    /**
     * @return void
     */
    public function SwitchRightDrawerOpened() {}

}
