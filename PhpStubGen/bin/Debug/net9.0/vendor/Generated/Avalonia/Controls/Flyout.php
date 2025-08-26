<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Flyout
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Flyout extends \Avalonia\Controls\Primitives\PopupFlyoutBase
{
    /**
     * @var \Avalonia\Controls\Classes
     * Gets the Classes collection to apply to the FlyoutPresenter this Flyout is hosting
     */
    public $FlyoutPresenterClasses;

    /**
     * @var \Avalonia\Styling\ControlTheme
     * Gets or sets the  that is applied to the container element generated for the flyout presenter.
     */
    public $FlyoutPresenterTheme;

    /**
     * @var \System\Object
     * Gets or sets the content to display in this flyout
     */
    public $Content;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the data template used to display the content of the flyout.
     */
    public $ContentTemplate;

}
