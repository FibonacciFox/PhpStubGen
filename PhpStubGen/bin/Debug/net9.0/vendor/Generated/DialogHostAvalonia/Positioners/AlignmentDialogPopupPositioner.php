<?php
declare(strict_types=1);

namespace DialogHostAvalonia\Positioners;

/**
 * Stub generated from .NET type DialogHostAvalonia.Positioners.AlignmentDialogPopupPositioner
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Positions the popup according to ,  and even
 */
class AlignmentDialogPopupPositioner extends \Avalonia\AvaloniaObject implements \DialogHostAvalonia\Positioners\IDialogPopupPositioner, \DialogHostAvalonia\Positioners\IDialogPopupPositionerConstrainable
{
    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     */
    public $HorizontalAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     */
    public $VerticalAlignment;

    /**
     * @var \Avalonia\Thickness
     */
    public $Margin;

    /**
     * @param \Avalonia\Size $anchorRectangle
     * @param \Avalonia\Size $size
     * @return \Avalonia\Rect
     */
    public function Update($anchorRectangle, $size) {}

    /**
     * @param \Avalonia\Size $availableSize
     * @return \Avalonia\Size
     */
    public function Constrain($availableSize) {}

}
