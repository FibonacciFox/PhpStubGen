<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.Popup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Displays a popup window.
 */
class Popup extends \Avalonia\Controls\Control implements \Avalonia\Controls\Diagnostics\IPopupHostProvider
{
    /**
     * @var \Avalonia\Controls\Primitives\IPopupHost
     */
    public $Host;

    /**
     * @var bool
     * Gets or sets a hint to the window manager that a shadow should be added to the popup.
     */
    public $WindowManagerAddShadowHint;

    /**
     * @var \Avalonia\Controls\Control
     * Gets or sets the control to display in the popup.
     */
    public $Child;

    /**
     * @var \Avalonia\IAvaloniaDependencyResolver
     * Gets or sets a dependency resolver for the .
     */
    public $DependencyResolver;

    /**
     * @var bool
     * Gets or sets a value that determines whether the popup inherits the render transform from its . Defaults to false.
     */
    public $InheritsTransform;

    /**
     * @var bool
     * Gets or sets a value that determines how the  can be dismissed.
     */
    public $IsLightDismissEnabled;

    /**
     * @var bool
     * Gets or sets a value indicating whether the popup is currently open.
     */
    public $IsOpen;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupAnchor
     * Gets or sets the anchor point on the  when is .
     */
    public $PlacementAnchor;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupPositionerConstraintAdjustment
     * Gets or sets a value describing how the popup position will be adjusted if the unadjusted position would result in the popup being partly constrained.
     */
    public $PlacementConstraintAdjustment;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupGravity
     * Gets or sets a value which defines in what direction the popup should open when  is .
     */
    public $PlacementGravity;

    /**
     * @var \Avalonia\Controls\PlacementMode
     */
    public $PlacementMode;

    /**
     * @var \Avalonia\Controls\PlacementMode
     * Gets or sets the desired placement of the popup in relation to the .
     */
    public $Placement;

    /**
     * @var \Avalonia\Controls\Control
     * Gets or sets the control that is used to determine the popup's position.
     */
    public $PlacementTarget;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacementCallback
     * Gets or sets a delegate handler method that positions the Popup control, when  is set to .
     */
    public $CustomPopupPlacementCallback;

    /**
     * @var bool
     * Gets or sets a value indicating whether the event that closes the popup is passed through to the parent window.
     */
    public $OverlayDismissEventPassThrough;

    /**
     * @var \Avalonia\Input\IInputElement
     * Gets or sets an element that should receive pointer input events even when underneath the popup's overlay.
     */
    public $OverlayInputPassThroughElement;

    /**
     * @var float
     * Gets or sets the Horizontal offset of the popup in relation to the .
     */
    public $HorizontalOffset;

    /**
     * @var float
     * Gets or sets the Vertical offset of the popup in relation to the .
     */
    public $VerticalOffset;

    /**
     * @var bool
     * Gets or sets whether this popup appears on top of all other windows
     */
    public $Topmost;

    /**
     * @var bool
     * Gets or sets a value indicating whether the popup, on show, transfers focus from any focused native control to Avalonia. The default is true.
     */
    public $TakesFocusFromNativeControl;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the popup should be shown in the overlay layer of the parent window.
     */
    public $ShouldUseOverlayLayer;

    /**
     * @var bool
     * Gets a value that indicates whether the popup is shown in the overlay layer of the parent window.
     */
    public $IsUsingOverlayLayer;

    /**
     * @var bool
     */
    public $IsPointerOverPopup;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the popup closes.
     * Use: $hook = $this->Closed->add(callable $callback);
     */
    public $Closed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the popup opens.
     * Use: $hook = $this->Opened->add(callable $callback);
     */
    public $Opened;

    /**
     * Opens the popup.
     * @return void
     */
    public function Open() {}

    /**
     * Closes the popup.
     * @return void
     */
    public function Close() {}

    /**
     * Gets the value of the  attached property on the specified control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return bool
     */
    public static function GetTakesFocusFromNativeControl($control) {}

    /**
     * Sets the value of the  attached property on the specified control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param bool $value The value of the TakesFocusFromNativeControl property.
     * @return void
     */
    public static function SetTakesFocusFromNativeControl($control, $value) {}

    /**
     * @param \Avalonia\Visual $visual
     * @return bool
     */
    public function IsInsidePopup($visual) {}

    /**
     * @return \Avalonia\Controls\Primitives\IPopupHost
     */
    public function get_PopupHost() {}

}
