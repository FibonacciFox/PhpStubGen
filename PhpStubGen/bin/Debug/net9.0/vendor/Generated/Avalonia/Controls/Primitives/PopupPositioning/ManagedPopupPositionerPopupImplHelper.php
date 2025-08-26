<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives\PopupPositioning;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupPositioning.ManagedPopupPositionerPopupImplHelper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class is used to simplify integration of IPopupImpl implementations with popup positioner
 */
class ManagedPopupPositionerPopupImplHelper implements \Avalonia\Controls\Primitives\PopupPositioning\IManagedPopupPositionerPopup
{
    /**
     * @var \Avalonia\Rect
     */
    public $ParentClientAreaScreenGeometry;

    /**
     * @var float
     */
    public $Scaling;

    /**
     * @param \Avalonia\Point $devicePoint
     * @param \Avalonia\Size $virtualSize
     * @return void
     */
    public function MoveAndResize($devicePoint, $virtualSize) {}

    /**
     * @return \Avalonia\Rect
     */
    public function get_ParentClientAreaScreenGeometry() {}

    /**
     * @return float
     */
    public function get_Scaling() {}

}
