<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ContextMenu
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control context menu.
 */
class ContextMenu extends \Avalonia\Controls\MenuBase implements \Avalonia\Controls\Diagnostics\IPopupHostProvider
{
    /**
     * @var float
     */
    public $HorizontalOffset;

    /**
     * @var float
     */
    public $VerticalOffset;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupAnchor
     */
    public $PlacementAnchor;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupPositionerConstraintAdjustment
     */
    public $PlacementConstraintAdjustment;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupGravity
     */
    public $PlacementGravity;

    /**
     * @var \Avalonia\Controls\PlacementMode
     */
    public $PlacementMode;

    /**
     * @var \Avalonia\Controls\PlacementMode
     */
    public $Placement;

    /**
     * @var bool
     */
    public $WindowManagerAddShadowHint;

    /**
     * @var \Avalonia\Controls\Control
     */
    public $PlacementTarget;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacementCallback
     */
    public $CustomPopupPlacementCallback;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the value of the  property is changing from false to true.
     * Use: $hook = $this->Opening->add(callable $callback);
     */
    public $Opening;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the value of the  property is changing from true to false.
     * Use: $hook = $this->Closing->add(callable $callback);
     */
    public $Closing;

    /**
     * @method void Open(\Avalonia\Controls\Control $control)
     */
    /**
     * Opens the menu.
     * @return void
     */
    public function Open() {}

    /**
     * Closes the menu.
     * @return void
     */
    public function Close() {}

    /**
     * @return \Avalonia\Controls\Primitives\IPopupHost
     */
    public function get_PopupHost() {}

}
