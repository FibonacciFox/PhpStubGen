<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKColorSpaceTransferFn
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the coefficients for a common transfer function equation.
 */
class SKColorSpaceTransferFn extends \System\ValueType
{
    /**
     * @var \SkiaSharp\SKColorSpaceTransferFn
     * To be added.
     */
    public static $Srgb;

    /**
     * @var \SkiaSharp\SKColorSpaceTransferFn
     * To be added.
     */
    public static $TwoDotTwo;

    /**
     * @var \SkiaSharp\SKColorSpaceTransferFn
     * To be added.
     */
    public static $Linear;

    /**
     * @var \SkiaSharp\SKColorSpaceTransferFn
     * To be added.
     */
    public static $Rec2020;

    /**
     * @var \SkiaSharp\SKColorSpaceTransferFn
     * To be added.
     */
    public static $Pq;

    /**
     * @var \SkiaSharp\SKColorSpaceTransferFn
     * To be added.
     */
    public static $Hlg;

    /**
     * @var array
     * Gets the coefficients as an array with the form [G, A, B, C, D, E, F].
     */
    public $Values;

    /**
     * @var float
     * Gets or sets the G coefficient.
     */
    public $G;

    /**
     * @var float
     * Gets or sets the A coefficient.
     */
    public $A;

    /**
     * @var float
     * Gets or sets the B coefficient.
     */
    public $B;

    /**
     * @var float
     * Gets or sets the C coefficient.
     */
    public $C;

    /**
     * @var float
     * Gets or sets the D coefficient.
     */
    public $D;

    /**
     * @var float
     * Gets or sets the E coefficient.
     */
    public $E;

    /**
     * @var float
     * Gets or sets the F coefficient.
     */
    public $F;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Inverts coefficients for a common transfer function equation.
     * @return \SkiaSharp\SKColorSpaceTransferFn Returns the mathematically inverted parametric transfer function equation.
     */
    public function Invert() {}

    /**
     * Transform a single input by this transfer function.
     * @param float $x The input to transform.
     * @return float Returns the transformed input.
     */
    public function Transform($x) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKColorSpaceTransferFn $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
