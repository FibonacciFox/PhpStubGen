<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKLattice
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies coordinates to divide a bitmap into ( * ) rectangles.
 */
class SKLattice extends \System\ValueType
{
    /**
     * @var array
     * Gets or sets the x-coordinates for the lattice.
     */
    public $XDivs;

    /**
     * @var array
     * Gets or sets the y-coordinates for the lattice.
     */
    public $YDivs;

    /**
     * @var array
     * Gets or sets the color for each of the lattice rectangles.
     */
    public $RectTypes;

    /**
     * @var array
     * Gets or sets the array of fill types, one per rectangular grid entry.
     */
    public $Colors;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKLattice $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
