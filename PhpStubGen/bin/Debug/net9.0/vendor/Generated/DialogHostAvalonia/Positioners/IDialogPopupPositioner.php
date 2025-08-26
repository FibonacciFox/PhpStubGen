<?php
declare(strict_types=1);

namespace DialogHostAvalonia\Positioners;

/**
 * Stub generated from .NET type DialogHostAvalonia.Positioners.IDialogPopupPositioner
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows you to define custom positioners for your 's popups
 */
interface IDialogPopupPositioner
{
    /**
     * Called when we need to determine popup location (after opening, window resizing, etc)
     * @param \Avalonia\Size $anchorRectangle Owner's rectangle size
     * @param \Avalonia\Size $size Size of popup
     * @return \Avalonia\Rect
     */
    public function Update($anchorRectangle, $size);

}
