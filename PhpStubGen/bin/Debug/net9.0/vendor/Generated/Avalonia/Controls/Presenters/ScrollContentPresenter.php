<?php
declare(strict_types=1);

namespace Avalonia\Controls\Presenters;

/**
 * Stub generated from .NET type Avalonia.Controls.Presenters.ScrollContentPresenter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Presents a scrolling view of content inside a .
 */
class ScrollContentPresenter extends \Avalonia\Controls\Presenters\ContentPresenter implements \Avalonia\Controls\Primitives\IScrollable, \Avalonia\Controls\IScrollAnchorProvider
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the content can be scrolled horizontally.
     */
    public $CanHorizontallyScroll;

    /**
     * @var bool
     * Gets or sets a value indicating whether the content can be scrolled horizontally.
     */
    public $CanVerticallyScroll;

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
     * Gets or sets if scroll chaining is enabled. The default value is true.
     */
    public $IsScrollChainingEnabled;

    /**
     * Attempts to bring a portion of the target visual into view by scrolling the content.
     * @param \Avalonia\Visual $target The target visual.
     * @param \Avalonia\Rect $targetRect The portion of the target visual to bring into view.
     * @return bool True if the scroll offset was changed; otherwise false.
     */
    public function BringDescendantIntoView($target, $targetRect) {}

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
     * Registers a control as a potential scroll anchor candidate.
     * @param \Avalonia\Controls\Control $element A control within the subtree of the .
     * @return void
     */
    public function RegisterAnchorCandidate($element) {}

    /**
     * Unregisters a control as a potential scroll anchor candidate.
     * @param \Avalonia\Controls\Control $element A control within the subtree of the .
     * @return void
     */
    public function UnregisterAnchorCandidate($element) {}

}
