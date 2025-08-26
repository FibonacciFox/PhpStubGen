<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.CornerRadius
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the radii of a rectangle's corners.
 */
class CornerRadius extends \System\ValueType
{
    /**
     * @var float
     * Radius of the top left corner.
     */
    public $TopLeft;

    /**
     * @var float
     * Radius of the top right corner.
     */
    public $TopRight;

    /**
     * @var float
     * Radius of the bottom right corner.
     */
    public $BottomRight;

    /**
     * @var float
     * Radius of the bottom left corner.
     */
    public $BottomLeft;

    /**
     * @var bool
     * Gets a value indicating whether all corner radii are equal.
     */
    public $IsUniform;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Returns a boolean indicating whether the corner radius is equal to the other given corner radius.
     * @param \Avalonia\CornerRadius $other The other corner radius to test equality against.
     * @return bool True if this corner radius is equal to other; False otherwise.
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

    /**
     * @param string $s
     * @return \Avalonia\CornerRadius
     */
    public static function Parse($s) {}

}
