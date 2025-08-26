<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.MenuFlyout
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MenuFlyout extends \Avalonia\Controls\Primitives\PopupFlyoutBase
{
    /**
     * @var \Avalonia\Controls\Classes
     */
    public $FlyoutPresenterClasses;

    /**
     * @var \Avalonia\Controls\ItemCollection
     */
    public $Items;

    /**
     * @var \System\Collections\IEnumerable
     * Gets or sets the items of the MenuFlyout
     */
    public $ItemsSource;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the template used for the items
     */
    public $ItemTemplate;

    /**
     * @var \Avalonia\Styling\ControlTheme
     * Gets or sets the  that is applied to the container element generated for each item.
     */
    public $ItemContainerTheme;

    /**
     * @var \Avalonia\Styling\ControlTheme
     * Gets or sets the  that is applied to the container element generated for the flyout presenter.
     */
    public $FlyoutPresenterTheme;

}
