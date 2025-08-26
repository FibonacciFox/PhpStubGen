<?php
declare(strict_types=1);

namespace DialogHostAvalonia\Positioners;

/**
 * Stub generated from .NET type DialogHostAvalonia.Positioners.IDialogPopupPositionerConstrainable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implement this for your positioner if it constrains the popup, e.g. margin
 */
interface IDialogPopupPositionerConstrainable
{
    /**
     * Constrain the space available for popup
     * @param \Avalonia\Size $availableSize Initial size
     * @return \Avalonia\Size Constrained size
     */
    public function Constrain($availableSize);

}
