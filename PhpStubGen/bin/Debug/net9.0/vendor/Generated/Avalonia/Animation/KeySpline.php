<?php
declare(strict_types=1);

namespace Avalonia\Animation;

/**
 * Stub generated from .NET type Avalonia.Animation.KeySpline
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Determines how an animation is used based on a cubic bezier curve. X1 and X2 must be between 0.0 and 1.0, inclusive. See https://docs.microsoft.com/en-us/dotnet/api/system.windows.media.animation.keyspline
 */
class KeySpline extends \Avalonia\AvaloniaObject
{
    /**
     * @var float
     * X coordinate of the first control point
     */
    public $ControlPointX1;

    /**
     * @var float
     * Y coordinate of the first control point
     */
    public $ControlPointY1;

    /**
     * @var float
     * X coordinate of the second control point
     */
    public $ControlPointX2;

    /**
     * @var float
     * Y coordinate of the second control point
     */
    public $ControlPointY2;

    /**
     * Parse a  from a string. The string needs to contain 4 values in it for the 2 control points.
     * @param string $value string with 4 values in it
     * @param \System\Globalization\CultureInfo $culture culture of the string
     * @return \Avalonia\Animation\KeySpline A  with the appropriate values set
     */
    public static function Parse($value, $culture) {}

    /**
     * Calculates spline progress from a linear progress.
     * @param float $linearProgress the linear progress
     * @return float the spline progress
     */
    public function GetSplineProgress($linearProgress) {}

    /**
     * Check to see whether the  is valid by looking at its X values.
     * @return bool true if the X values for this  fall in acceptable range; false otherwise.
     */
    public function IsValid() {}

}
