<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.SplitView
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control with two views: A collapsible pane and an area for content
 */
class SplitView extends \Avalonia\Controls\ContentControl
{
    /**
     * @var float
     * Gets or sets the length of the pane when in or  mode
     */
    public $CompactPaneLength;

    /**
     * @var \Avalonia\Controls\SplitViewDisplayMode
     * Gets or sets the  for the SplitView
     */
    public $DisplayMode;

    /**
     * @var bool
     * Gets or sets whether the pane is open or closed
     */
    public $IsPaneOpen;

    /**
     * @var float
     * Gets or sets the length of the pane when open
     */
    public $OpenPaneLength;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the background of the pane
     */
    public $PaneBackground;

    /**
     * @var \Avalonia\Controls\SplitViewPanePlacement
     * Gets or sets the  for the SplitView
     */
    public $PanePlacement;

    /**
     * @var \System\Object
     * Gets or sets the Pane for the SplitView
     */
    public $Pane;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the data template used to display the header content of the control.
     */
    public $PaneTemplate;

    /**
     * @var bool
     * Gets or sets whether WinUI equivalent LightDismissOverlayMode is enabled When enabled, and the pane is open in Overlay or CompactOverlay mode, the contents of the  are darkened to visually separate the open pane and the rest of the .
     */
    public $UseLightDismissOverlayMode;

    /**
     * @var \Avalonia\Controls\Primitives\SplitViewTemplateSettings
     * Gets or sets the TemplateSettings for the .
     */
    public $TemplateSettings;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the pane is closed.
     * Use: $hook = $this->PaneClosed->add(callable $callback);
     */
    public $PaneClosed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the pane is closing.
     * Use: $hook = $this->PaneClosing->add(callable $callback);
     */
    public $PaneClosing;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the pane is opened.
     * Use: $hook = $this->PaneOpened->add(callable $callback);
     */
    public $PaneOpened;

    /**
     * @var \Pchp\Core\ClrEvent
     * Fired when the pane is opening.
     * Use: $hook = $this->PaneOpening->add(callable $callback);
     */
    public $PaneOpening;

}
