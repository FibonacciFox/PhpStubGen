<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives\PopupPositioning;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupPositioning.IManagedPopupPositionerPopup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IManagedPopupPositionerPopup
{
    /**
     * @property \Avalonia\Rect $ParentClientAreaScreenGeometry
     * @property float $Scaling
     */
    /**
     * @param \Avalonia\Point $devicePoint
     * @param \Avalonia\Size $virtualSize
     * @return void
     */
    public function MoveAndResize($devicePoint, $virtualSize);

}
