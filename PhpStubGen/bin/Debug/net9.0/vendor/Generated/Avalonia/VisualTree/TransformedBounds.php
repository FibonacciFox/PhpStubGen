<?php
declare(strict_types=1);

namespace Avalonia\VisualTree;

/**
 * Stub generated from .NET type Avalonia.VisualTree.TransformedBounds
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds information about the bounds of a control, together with a transform and a clip.
 */
class TransformedBounds extends \System\ValueType
{
    /**
     * @var \Avalonia\Rect
     * Gets the control's bounds in its local coordinate space.
     */
    public $Bounds;

    /**
     * @var \Avalonia\Rect
     * Gets the control's clip rectangle in global coordinate space.
     */
    public $Clip;

    /**
     * @var \Avalonia\Matrix
     * Gets the transform from local to global coordinate space.
     */
    public $Transform;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Avalonia\Point $point
     * @return bool
     */
    public function Contains($point) {}

    /**
     * @param \Avalonia\VisualTree\TransformedBounds $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return string
     */
    public function ToString() {}

}
