<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TabControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A tab control that displays a tab strip along with the content of the selected tab.
 */
class TabControl extends \Avalonia\Controls\Primitives\SelectingItemsControl implements \Avalonia\Controls\Presenters\IContentPresenterHost
{
    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     * Gets or sets the horizontal alignment of the content within the control.
     */
    public $HorizontalContentAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     * Gets or sets the vertical alignment of the content within the control.
     */
    public $VerticalContentAlignment;

    /**
     * @var \Avalonia\Controls\Dock
     * Gets or sets the tabstrip placement of the TabControl.
     */
    public $TabStripPlacement;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the default data template used to display the content of the selected tab.
     */
    public $ContentTemplate;

    /**
     * @var \System\Object
     * Gets or sets the content of the selected tab.
     */
    public $SelectedContent;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the content template for the selected tab.
     */
    public $SelectedContentTemplate;

    /**
     * Registers an  with a host control.
     * @param \Avalonia\Controls\Presenters\ContentPresenter $presenter The content presenter.
     * @return bool True if the content presenter should add its child to the logical children of the host; otherwise false.
     */
    public function RegisterContentPresenter($presenter) {}

}
