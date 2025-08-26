<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupFlyoutBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PopupFlyoutBase extends \Avalonia\Controls\Primitives\FlyoutBase implements \Avalonia\Controls\Diagnostics\IPopupHostProvider
{
    /**
     * @var \Avalonia\Controls\PlacementMode
     */
    public $Placement;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupGravity
     */
    public $PlacementGravity;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupAnchor
     */
    public $PlacementAnchor;

    /**
     * @var float
     */
    public $HorizontalOffset;

    /**
     * @var float
     */
    public $VerticalOffset;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacementCallback
     */
    public $CustomPopupPlacementCallback;

    /**
     * @var \Avalonia\Controls\FlyoutShowMode
     * Gets or sets the desired ShowMode
     */
    public $ShowMode;

    /**
     * @var bool
     * Gets or sets a value indicating whether the event that closes the flyout is passed through to the parent window.
     */
    public $OverlayDismissEventPassThrough;

    /**
     * @var \Avalonia\Input\IInputElement
     * Gets or sets an element that should receive pointer input events even when underneath the flyout's overlay.
     */
    public $OverlayInputPassThroughElement;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupPositionerConstraintAdjustment
     */
    public $PlacementConstraintAdjustment;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Closing->add(callable $callback);
     */
    public $Closing;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Opening->add(callable $callback);
     */
    public $Opening;

    /**
     * @method void ShowAt(\Avalonia\Controls\Control $placementTarget, bool $showAtPointer)
     */
    /**
     * Shows the Flyout at the given Control
     * @param \Avalonia\Controls\Control $placementTarget The control to show the Flyout at
     * @return void
     */
    public function ShowAt($placementTarget) {}

    /**
     * Hides the Flyout
     * @return void
     */
    public function Hide() {}

    /**
     * @return \Avalonia\Controls\Primitives\IPopupHost
     */
    public function get_PopupHost() {}

}
