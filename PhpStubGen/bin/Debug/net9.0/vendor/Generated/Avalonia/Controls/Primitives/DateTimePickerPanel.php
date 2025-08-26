<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.DateTimePickerPanel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DateTimePickerPanel extends \Avalonia\Controls\Panel implements \Avalonia\Controls\Primitives\ILogicalScrollable
{
    /**
     * @var \Avalonia\Controls\Primitives\DateTimePickerPanelType
     * Gets or sets what this panel displays in date or time units
     */
    public $PanelType;

    /**
     * @var float
     * Gets or sets the height of each item
     */
    public $ItemHeight;

    /**
     * @var string
     * Gets or sets the string format for the items, using standard .net DateTime or TimeSpan formatting. Format must match panel type
     */
    public $ItemFormat;

    /**
     * @var bool
     * Gets or sets whether the panel should loop
     */
    public $ShouldLoop;

    /**
     * @var int
     * Gets or sets the minimum value
     */
    public $MinimumValue;

    /**
     * @var int
     * Gets or sets the maximum value
     */
    public $MaximumValue;

    /**
     * @var int
     * Gets or sets the selected value
     */
    public $SelectedValue;

    /**
     * @var int
     * Gets or sets the increment
     */
    public $Increment;

    /**
     * @var \Avalonia\Vector
     */
    public $Offset;

    /**
     * @var bool
     */
    public $CanHorizontallyScroll;

    /**
     * @var bool
     */
    public $CanVerticallyScroll;

    /**
     * @var bool
     */
    public $IsLogicalScrollEnabled;

    /**
     * @var \Avalonia\Size
     */
    public $ScrollSize;

    /**
     * @var \Avalonia\Size
     */
    public $PageScrollSize;

    /**
     * @var \Avalonia\Size
     */
    public $Extent;

    /**
     * @var \Avalonia\Size
     */
    public $Viewport;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->ScrollInvalidated->add(callable $callback);
     */
    public $ScrollInvalidated;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->SelectionChanged->add(callable $callback);
     */
    public $SelectionChanged;

    /**
     * Refreshes the content of the visible items
     * @return void
     */
    public function RefreshItems() {}

    /**
     * Scrolls up the specified number of items
     * @param int $numItems
     * @return void
     */
    public function ScrollUp($numItems = null) {}

    /**
     * Scrolls down the specified number of items
     * @param int $numItems
     * @return void
     */
    public function ScrollDown($numItems = null) {}

    /**
     * @param \Avalonia\Controls\Control $target
     * @param \Avalonia\Rect $targetRect
     * @return bool
     */
    public function BringIntoView($target, $targetRect) {}

    /**
     * @param \Avalonia\Input\NavigationDirection $direction
     * @param \Avalonia\Controls\Control $from
     * @return \Avalonia\Controls\Control
     */
    public function GetControlInDirection($direction, $from) {}

    /**
     * @param \System\EventArgs $e
     * @return void
     */
    public function RaiseScrollInvalidated($e) {}

    /**
     * @return bool
     */
    public function get_CanHorizontallyScroll() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_CanHorizontallyScroll($value) {}

    /**
     * @return bool
     */
    public function get_CanVerticallyScroll() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_CanVerticallyScroll($value) {}

    /**
     * @return bool
     */
    public function get_IsLogicalScrollEnabled() {}

    /**
     * @return \Avalonia\Size
     */
    public function get_ScrollSize() {}

    /**
     * @return \Avalonia\Size
     */
    public function get_PageScrollSize() {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_ScrollInvalidated($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_ScrollInvalidated($value) {}

}
