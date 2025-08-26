<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives\PopupPositioning;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupPositioning.PopupPositionerParameters
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides positioning parameters to .
 */
class PopupPositionerParameters extends \System\ValueType
{
    /**
     * @var \Avalonia\Size
     * Set the size of the popup that is to be positioned with the positioner object, in device- independent pixels.
     */
    public $Size;

    /**
     * @var \Avalonia\Rect
     * Specifies the anchor rectangle within the parent that the popup will be placed relative to, in device-independent pixels.
     */
    public $AnchorRectangle;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupAnchor
     * Defines the anchor point for the anchor rectangle.
     */
    public $Anchor;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupGravity
     * Defines in what direction a popup should be positioned, relative to the anchor point of the parent.
     */
    public $Gravity;

    /**
     * @var \Avalonia\Controls\Primitives\PopupPositioning\PopupPositionerConstraintAdjustment
     * Specify how the popup should be positioned if the originally intended position caused the popup to be constrained.
     */
    public $ConstraintAdjustment;

    /**
     * @var \Avalonia\Point
     * Specify the popup position offset relative to the position of the anchor on the anchor rectangle and the anchor on the popup.
     */
    public $Offset;

    /**
     * @method bool Equals(\Avalonia\Controls\Primitives\PopupPositioning\PopupPositionerParameters $other)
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

}
