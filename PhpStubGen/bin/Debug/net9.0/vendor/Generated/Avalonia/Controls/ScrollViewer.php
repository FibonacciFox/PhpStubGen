<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ScrollViewer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control which scrolls its content if the content is bigger than the space available.
 */
class ScrollViewer extends \Avalonia\Controls\ContentControl implements \Avalonia\Controls\Primitives\IScrollable, \Avalonia\Controls\IScrollAnchorProvider, \Avalonia\Controls\Primitives\IInternalScroller
{
    /**
     * @var bool
     * Gets or sets a value that determines whether the  uses a bring-into-view scroll behavior when an item in the view gets focus.
     */
    public $BringIntoViewOnFocusChange;

    /**
     * @var \Avalonia\Size
     * Gets the extent of the scrollable content.
     */
    public $Extent;

    /**
     * @var \Avalonia\Vector
     * Gets or sets the current scroll offset.
     */
    public $Offset;

    /**
     * @var \Avalonia\Size
     * Gets the size of the viewport on the scrollable content.
     */
    public $Viewport;

    /**
     * @var \Avalonia\Size
     * Gets the large (page) change value for the scroll viewer.
     */
    public $LargeChange;

    /**
     * @var \Avalonia\Size
     * Gets the small (line) change value for the scroll viewer.
     */
    public $SmallChange;

    /**
     * @var \Avalonia\Controls\Primitives\ScrollBarVisibility
     * Gets or sets the horizontal scrollbar visibility.
     */
    public $HorizontalScrollBarVisibility;

    /**
     * @var \Avalonia\Controls\Primitives\ScrollBarVisibility
     * Gets or sets the vertical scrollbar visibility.
     */
    public $VerticalScrollBarVisibility;

    /**
     * @var \Avalonia\Controls\Control
     */
    public $CurrentAnchor;

    /**
     * @var \Avalonia\Vector
     * Gets the maximum scrolling distance (which is  - ).
     */
    public $ScrollBarMaximum;

    /**
     * @var bool
     * Gets a value that indicates whether any scrollbar is expanded.
     */
    public $IsExpanded;

    /**
     * @var \Avalonia\Controls\Primitives\SnapPointsType
     * Gets or sets how scroll gesture reacts to the snap points along the horizontal axis.
     */
    public $HorizontalSnapPointsType;

    /**
     * @var \Avalonia\Controls\Primitives\SnapPointsType
     * Gets or sets how scroll gesture reacts to the snap points along the vertical axis.
     */
    public $VerticalSnapPointsType;

    /**
     * @var \Avalonia\Controls\Primitives\SnapPointsAlignment
     * Gets or sets how the existing snap points are horizontally aligned versus the initial viewport.
     */
    public $HorizontalSnapPointsAlignment;

    /**
     * @var \Avalonia\Controls\Primitives\SnapPointsAlignment
     * Gets or sets how the existing snap points are vertically aligned versus the initial viewport.
     */
    public $VerticalSnapPointsAlignment;

    /**
     * @var bool
     * Gets a value that indicates whether scrollbars can hide itself when user is not interacting with it.
     */
    public $AllowAutoHide;

    /**
     * @var bool
     * Gets or sets if scroll chaining is enabled. The default value is true.
     */
    public $IsScrollChainingEnabled;

    /**
     * @var bool
     * Gets or sets whether scroll gestures should include inertia in their behavior and value.
     */
    public $IsScrollInertiaEnabled;

    /**
     * @var bool
     * Gets or sets whether dragging of  elements should update the  only when the user releases the mouse.
     */
    public $IsDeferredScrollingEnabled;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when changes are detected to the scroll position, extent, or viewport size.
     * Use: $hook = $this->ScrollChanged->add(callable $callback);
     */
    public $ScrollChanged;

    /**
     * Scrolls the content up one line.
     * @return void
     */
    public function LineUp() {}

    /**
     * Scrolls the content down one line.
     * @return void
     */
    public function LineDown() {}

    /**
     * Scrolls the content left one line.
     * @return void
     */
    public function LineLeft() {}

    /**
     * Scrolls the content right one line.
     * @return void
     */
    public function LineRight() {}

    /**
     * Scrolls the content upward by one page.
     * @return void
     */
    public function PageUp() {}

    /**
     * Scrolls the content downward by one page.
     * @return void
     */
    public function PageDown() {}

    /**
     * Scrolls the content left by one page.
     * @return void
     */
    public function PageLeft() {}

    /**
     * Scrolls the content tight by one page.
     * @return void
     */
    public function PageRight() {}

    /**
     * Scrolls to the top-left corner of the content.
     * @return void
     */
    public function ScrollToHome() {}

    /**
     * Scrolls to the bottom-left corner of the content.
     * @return void
     */
    public function ScrollToEnd() {}

    /**
     * Gets the value of the  attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return bool The value of the property.
     */
    public static function GetBringIntoViewOnFocusChange($control) {}

    /**
     * Gets the value of the  attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param bool $value The value of the property.
     * @return void
     */
    public static function SetBringIntoViewOnFocusChange($control, $value) {}

    /**
     * Gets the value of the HorizontalScrollBarVisibility attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return \Avalonia\Controls\Primitives\ScrollBarVisibility The value of the property.
     */
    public static function GetHorizontalScrollBarVisibility($control) {}

    /**
     * Gets the value of the HorizontalScrollBarVisibility attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param \Avalonia\Controls\Primitives\ScrollBarVisibility $value The value of the property.
     * @return void
     */
    public static function SetHorizontalScrollBarVisibility($control, $value) {}

    /**
     * Gets the value of the HorizontalSnapPointsType attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return \Avalonia\Controls\Primitives\SnapPointsType The value of the property.
     */
    public static function GetHorizontalSnapPointsType($control) {}

    /**
     * Gets the value of the HorizontalSnapPointsType attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param \Avalonia\Controls\Primitives\SnapPointsType $value The value of the property.
     * @return void
     */
    public static function SetHorizontalSnapPointsType($control, $value) {}

    /**
     * Gets the value of the VerticalSnapPointsType attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return \Avalonia\Controls\Primitives\SnapPointsType The value of the property.
     */
    public static function GetVerticalSnapPointsType($control) {}

    /**
     * Gets the value of the VerticalSnapPointsType attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param \Avalonia\Controls\Primitives\SnapPointsType $value The value of the property.
     * @return void
     */
    public static function SetVerticalSnapPointsType($control, $value) {}

    /**
     * Gets the value of the HorizontalSnapPointsAlignment attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return \Avalonia\Controls\Primitives\SnapPointsAlignment The value of the property.
     */
    public static function GetHorizontalSnapPointsAlignment($control) {}

    /**
     * Gets the value of the HorizontalSnapPointsAlignment attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param \Avalonia\Controls\Primitives\SnapPointsAlignment $value The value of the property.
     * @return void
     */
    public static function SetHorizontalSnapPointsAlignment($control, $value) {}

    /**
     * Gets the value of the VerticalSnapPointsAlignment attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return \Avalonia\Controls\Primitives\SnapPointsAlignment The value of the property.
     */
    public static function GetVerticalSnapPointsAlignment($control) {}

    /**
     * Gets the value of the VerticalSnapPointsAlignment attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param \Avalonia\Controls\Primitives\SnapPointsAlignment $value The value of the property.
     * @return void
     */
    public static function SetVerticalSnapPointsAlignment($control, $value) {}

    /**
     * Gets the value of the VerticalScrollBarVisibility attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return \Avalonia\Controls\Primitives\ScrollBarVisibility The value of the property.
     */
    public static function GetVerticalScrollBarVisibility($control) {}

    /**
     * Gets the value of the AllowAutoHideProperty attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param bool $value The value of the property.
     * @return void
     */
    public static function SetAllowAutoHide($control, $value) {}

    /**
     * Gets the value of the AllowAutoHideProperty attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return bool The value of the property.
     */
    public static function GetAllowAutoHide($control) {}

    /**
     * Sets the value of the IsScrollChainingEnabled attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param bool $value The value of the property.
     * @return void
     */
    public static function SetIsScrollChainingEnabled($control, $value) {}

    /**
     * Gets the value of the IsScrollChainingEnabled attached property.
     * @param \Avalonia\Controls\Control $control The control to read the value from.
     * @return bool The value of the property.
     */
    public static function GetIsScrollChainingEnabled($control) {}

    /**
     * Gets the value of the VerticalScrollBarVisibility attached property.
     * @param \Avalonia\Controls\Control $control The control to set the value on.
     * @param \Avalonia\Controls\Primitives\ScrollBarVisibility $value The value of the property.
     * @return void
     */
    public static function SetVerticalScrollBarVisibility($control, $value) {}

    /**
     * Gets whether scroll gestures should include inertia in their behavior and value.
     * @param \Avalonia\Controls\Control $control
     * @return bool
     */
    public static function GetIsScrollInertiaEnabled($control) {}

    /**
     * Sets whether scroll gestures should include inertia in their behavior and value.
     * @param \Avalonia\Controls\Control $control
     * @param bool $value
     * @return void
     */
    public static function SetIsScrollInertiaEnabled($control, $value) {}

    /**
     * Gets whether dragging of  elements should update the  only when the user releases the mouse.
     * @param \Avalonia\Controls\Control $control
     * @return bool
     */
    public static function GetIsDeferredScrollingEnabled($control) {}

    /**
     * Sets whether dragging of  elements should update the  only when the user releases the mouse.
     * @param \Avalonia\Controls\Control $control
     * @param bool $value
     * @return void
     */
    public static function SetIsDeferredScrollingEnabled($control, $value) {}

    /**
     * @param \Avalonia\Controls\Control $element
     * @return void
     */
    public function RegisterAnchorCandidate($element) {}

    /**
     * @param \Avalonia\Controls\Control $element
     * @return void
     */
    public function UnregisterAnchorCandidate($element) {}

    /**
     * @return \Avalonia\Size
     */
    public function get_Extent() {}

    /**
     * @return \Avalonia\Vector
     */
    public function get_Offset() {}

    /**
     * @param \Avalonia\Vector $value
     * @return void
     */
    public function set_Offset($value) {}

    /**
     * @return \Avalonia\Size
     */
    public function get_Viewport() {}

    /**
     * @return \Avalonia\Controls\Control
     */
    public function get_CurrentAnchor() {}

    /**
     * @return bool
     */
    public function get_CanHorizontallyScroll() {}

    /**
     * @return bool
     */
    public function get_CanVerticallyScroll() {}

}
