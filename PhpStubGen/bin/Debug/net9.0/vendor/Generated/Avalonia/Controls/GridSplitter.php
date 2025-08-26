<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.GridSplitter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the control that redistributes space between columns or rows of a  control.
 */
class GridSplitter extends \Avalonia\Controls\Primitives\Thumb
{
    /**
     * @var \Avalonia\Controls\GridResizeDirection
     * Indicates whether the Splitter resizes the Columns, Rows, or Both.
     */
    public $ResizeDirection;

    /**
     * @var \Avalonia\Controls\GridResizeBehavior
     * Indicates which Columns or Rows the Splitter resizes.
     */
    public $ResizeBehavior;

    /**
     * @var bool
     * Indicates whether to Preview the column resizing without updating layout.
     */
    public $ShowsPreview;

    /**
     * @var float
     * The Distance to move the splitter when pressing the keyboard arrow keys.
     */
    public $KeyboardIncrement;

    /**
     * @var float
     * Restricts splitter to move a multiple of the specified units.
     */
    public $DragIncrement;

}
