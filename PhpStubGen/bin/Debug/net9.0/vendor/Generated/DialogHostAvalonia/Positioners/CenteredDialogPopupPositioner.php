<?php
declare(strict_types=1);

namespace DialogHostAvalonia\Positioners;

/**
 * Stub generated from .NET type DialogHostAvalonia.Positioners.CenteredDialogPopupPositioner
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Positions the popup at the screen center
 */
class CenteredDialogPopupPositioner implements \DialogHostAvalonia\Positioners\IDialogPopupPositioner
{
    /**
     * @var \DialogHostAvalonia\Positioners\CenteredDialogPopupPositioner
     */
    public static $Instance;

    /**
     * @param \Avalonia\Size $anchorRectangle
     * @param \Avalonia\Size $size
     * @return \Avalonia\Rect
     */
    public function Update($anchorRectangle, $size) {}

}
