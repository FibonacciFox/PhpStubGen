<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.WrapPanel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Positions child elements in sequential position from left to right, breaking content to the next line at the edge of the containing box. Subsequent ordering happens sequentially from top to bottom or from right to left, depending on the value of the  property.
 */
class WrapPanel extends \Avalonia\Controls\Panel implements \Avalonia\Input\INavigableContainer
{
    /**
     * @var float
     * Gets or sets the spacing between lines.
     */
    public $ItemSpacing;

    /**
     * @var float
     * Gets or sets the spacing between items.
     */
    public $LineSpacing;

    /**
     * @var \Avalonia\Layout\Orientation
     * Gets or sets the orientation in which child controls will be laid out.
     */
    public $Orientation;

    /**
     * @var \Avalonia\Controls\WrapPanelItemsAlignment
     * Gets or sets the alignment of items in the WrapPanel.
     */
    public $ItemsAlignment;

    /**
     * @var float
     * Gets or sets the width of all items in the WrapPanel.
     */
    public $ItemWidth;

    /**
     * @var float
     * Gets or sets the height of all items in the WrapPanel.
     */
    public $ItemHeight;

    /**
     * Gets the next control in the specified direction.
     * @param \Avalonia\Input\NavigationDirection $direction The movement direction.
     * @param \Avalonia\Input\IInputElement $from The control from which movement begins.
     * @param bool $wrap Whether to wrap around when the first or last item is reached.
     * @return \Avalonia\Input\IInputElement The control.
     */
    public function GetControl($direction, $from, $wrap) {}

}
