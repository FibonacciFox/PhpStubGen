<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKColorSpacePrimaries
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a color gamut with primaries and a white point.
 */
class SKColorSpacePrimaries extends \System\ValueType
{
    /**
     * @var array
     * Gets the values of the primaries and white as an array with the form [RX, RY, GX, GY, BX, BY, WX, WY].
     */
    public $Values;

    /**
     * @var float
     * Gets or sets the red X-coordinate.
     */
    public $RX;

    /**
     * @var float
     * Gets or sets the red Y-coordinate.
     */
    public $RY;

    /**
     * @var float
     * Gets or sets the green X-coordinate.
     */
    public $GX;

    /**
     * @var float
     * Gets or sets the green Y-coordinate.
     */
    public $GY;

    /**
     * @var float
     * Gets or sets the blue X-coordinate.
     */
    public $BX;

    /**
     * @var float
     * Gets or sets the blue Y-coordinate.
     */
    public $BY;

    /**
     * @var float
     * Gets or sets the white X-coordinate.
     */
    public $WX;

    /**
     * @var float
     * Gets or sets the white Y-coordinate.
     */
    public $WY;

    /**
     * @method bool ToXyzD50(\SkiaSharp\SKMatrix44 $toXyzD50)
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * Converts primaries and a white point to a XYZ D50 matrix, the preferred color gamut representation of .
     * @return \SkiaSharp\SKMatrix44 Returns the XYZ D50 matrix, or  if the conversion is not possible.
     */
    public function ToXyzD50() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKColorSpaceXyz To be added.
     */
    public function ToColorSpaceXyz() {}

    /**
     * To be added.
     * @param \SkiaSharp\SKColorSpacePrimaries $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
