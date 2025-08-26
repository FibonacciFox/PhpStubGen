<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives\PopupPositioning;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupPositioning.CustomPopupPlacement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines custom placement parameters for a  callback.
 */
class CustomPopupPlacement
{
    /**
     * @var \Avalonia\Size
     * The  of the  control.
     */
    public $PopupSize;

    /**
     * @var \Avalonia\Visual
     * Placement target of the popup.
     */
    public $Target;

    /**
     * @var \Avalonia\Rect
     */
    public $AnchorRectangle;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupAnchor
     */
    public $Anchor;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupGravity
     */
    public $Gravity;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupPositionerConstraintAdjustment
     */
    public $ConstraintAdjustment;

    /**
     * @var \Avalonia\Point
     */
    public $Offset;

    /**
     * @method bool Equals(\Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacement $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return \Avalonia\Controls\Primitives\PopupPositioning\CustomPopupPlacement
     */
    public function _Clone__() {}

}
