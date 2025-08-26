<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.VirtualizingStackPanel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arranges and virtualizes content on a single line that is oriented either horizontally or vertically.
 */
class VirtualizingStackPanel extends \Avalonia\Controls\VirtualizingPanel implements \Avalonia\Controls\Primitives\IScrollSnapPointsInfo
{
    /**
     * @var \Avalonia\Layout\Orientation
     * Gets or sets the axis along which items are laid out.
     */
    public $Orientation;

    /**
     * @var bool
     * Gets or sets whether the horizontal snap points for the  are equidistant from each other.
     */
    public $AreHorizontalSnapPointsRegular;

    /**
     * @var bool
     * Gets or sets whether the vertical snap points for the  are equidistant from each other.
     */
    public $AreVerticalSnapPointsRegular;

    /**
     * @var float
     * Gets or sets the CacheLength.
     */
    public $CacheLength;

    /**
     * @var int
     * Gets the index of the first realized element, or -1 if no elements are realized.
     */
    public $FirstRealizedIndex;

    /**
     * @var int
     * Gets the index of the last realized element, or -1 if no elements are realized.
     */
    public $LastRealizedIndex;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the measurements for horizontal snap points change.
     * Use: $hook = $this->HorizontalSnapPointsChanged->add(callable $callback);
     */
    public $HorizontalSnapPointsChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the measurements for vertical snap points change.
     * Use: $hook = $this->VerticalSnapPointsChanged->add(callable $callback);
     */
    public $VerticalSnapPointsChanged;

    /**
     * @return bool
     */
    public function get_AreHorizontalSnapPointsRegular() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_AreHorizontalSnapPointsRegular($value) {}

    /**
     * @return bool
     */
    public function get_AreVerticalSnapPointsRegular() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_AreVerticalSnapPointsRegular($value) {}

}
