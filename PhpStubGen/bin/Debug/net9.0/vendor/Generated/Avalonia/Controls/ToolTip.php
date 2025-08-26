<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ToolTip
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control which pops up a hint when a control is hovered.
 */
class ToolTip extends \Avalonia\Controls\ContentControl implements \Avalonia\Controls\Diagnostics\IPopupHostProvider
{
    /**
     * Gets the value of the ToolTip.Tip attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return \System\Object The content to be displayed in the control's tooltip.
     */
    public static function GetTip($element) {}

    /**
     * Sets the value of the ToolTip.Tip attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param \System\Object $value The content to be displayed in the control's tooltip.
     * @return void
     */
    public static function SetTip($element, $value) {}

    /**
     * Gets the value of the ToolTip.IsOpen attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return bool A value indicating whether the tool tip is visible.
     */
    public static function GetIsOpen($element) {}

    /**
     * Sets the value of the ToolTip.IsOpen attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param bool $value A value indicating whether the tool tip is visible.
     * @return void
     */
    public static function SetIsOpen($element, $value) {}

    /**
     * Gets the value of the ToolTip.Placement attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return \Avalonia\Controls\PlacementMode A value indicating how the tool tip is positioned.
     */
    public static function GetPlacement($element) {}

    /**
     * Sets the value of the ToolTip.Placement attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param \Avalonia\Controls\PlacementMode $value A value indicating how the tool tip is positioned.
     * @return void
     */
    public static function SetPlacement($element, $value) {}

    /**
     * Gets the value of the ToolTip.HorizontalOffset attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return float A value indicating how the tool tip is positioned.
     */
    public static function GetHorizontalOffset($element) {}

    /**
     * Sets the value of the ToolTip.HorizontalOffset attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param float $value A value indicating how the tool tip is positioned.
     * @return void
     */
    public static function SetHorizontalOffset($element, $value) {}

    /**
     * Gets the value of the ToolTip.VerticalOffset attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return float A value indicating how the tool tip is positioned.
     */
    public static function GetVerticalOffset($element) {}

    /**
     * Sets the value of the ToolTip.VerticalOffset attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param float $value A value indicating how the tool tip is positioned.
     * @return void
     */
    public static function SetVerticalOffset($element, $value) {}

    /**
     * Gets the value of the ToolTip.ShowDelay attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return int A value indicating the time, in milliseconds, before a tool tip opens.
     */
    public static function GetShowDelay($element) {}

    /**
     * Sets the value of the ToolTip.ShowDelay attached property.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param int $value A value indicating the time, in milliseconds, before a tool tip opens.
     * @return void
     */
    public static function SetShowDelay($element, $value) {}

    /**
     * Gets the number of milliseconds since the last tooltip closed during which the tooltip of  will open immediately, or a negative value indicating that the tooltip will always wait for  before opening.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return int
     */
    public static function GetBetweenShowDelay($element) {}

    /**
     * Sets the number of milliseconds since the last tooltip closed during which the tooltip of  will open immediately.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param int $value The number of milliseconds to set, or a negative value to disable the behaviour.
     * @return void
     */
    public static function SetBetweenShowDelay($element, $value) {}

    /**
     * Gets whether a control will display a tooltip even if it disabled.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return bool
     */
    public static function GetShowOnDisabled($element) {}

    /**
     * Sets whether a control will display a tooltip even if it disabled.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param bool $value Whether the control is to display a tooltip even if it disabled.
     * @return void
     */
    public static function SetShowOnDisabled($element, $value) {}

    /**
     * Gets whether showing and hiding of a control's tooltip will be automatically controlled by Avalonia.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @return bool
     */
    public static function GetServiceEnabled($element) {}

    /**
     * Sets whether showing and hiding of a control's tooltip will be automatically controlled by Avalonia.
     * @param \Avalonia\Controls\Control $element The control to get the property from.
     * @param bool $value Whether the control is to display a tooltip even if it disabled.
     * @return void
     */
    public static function SetServiceEnabled($element, $value) {}

    /**
     * Gets the value of the ToolTip.CustomPopupPlacementCallback attached property.
     * @param \Avalonia\Controls\Control $element
     * @return \Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacementCallback
     */
    public static function GetCustomPopupPlacementCallback($element) {}

    /**
     * Sets the value of the ToolTip.CustomPopupPlacementCallback attached property.
     * @param \Avalonia\Controls\Control $element
     * @param \Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacementCallback $value
     * @return void
     */
    public static function SetCustomPopupPlacementCallback($element, $value) {}

    /**
     * @return \Avalonia\Controls\Primitives\IPopupHost
     */
    public function get_PopupHost() {}

}
