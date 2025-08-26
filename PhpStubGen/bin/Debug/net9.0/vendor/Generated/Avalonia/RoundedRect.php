<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.RoundedRect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RoundedRect extends \System\ValueType
{
    /**
     * @var \Avalonia\Rect
     */
    public $Rect;

    /**
     * @var \Avalonia\Vector
     */
    public $RadiiTopLeft;

    /**
     * @var \Avalonia\Vector
     */
    public $RadiiTopRight;

    /**
     * @var \Avalonia\Vector
     */
    public $RadiiBottomLeft;

    /**
     * @var \Avalonia\Vector
     */
    public $RadiiBottomRight;

    /**
     * @var bool
     */
    public $IsRounded;

    /**
     * @var bool
     */
    public $IsUniform;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Avalonia\RoundedRect $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param float $dx
     * @param float $dy
     * @return \Avalonia\RoundedRect
     */
    public function Inflate($dx, $dy) {}

    /**
     * @param float $dx
     * @param float $dy
     * @return \Avalonia\RoundedRect
     */
    public function Deflate($dx, $dy) {}

    /**
     * Determines whether a point is in the bounds of the rounded rectangle, exclusive of the rounded rectangle's bottom/right edge.
     * @param \Avalonia\Point $p The point.
     * @return bool true if the point is in the bounds of the rounded rectangle; otherwise false.
     */
    public function ContainsExclusive($p) {}

}
