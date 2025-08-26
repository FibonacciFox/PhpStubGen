<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Matrix3x2Extensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for the  struct.
 */
abstract class Matrix3x2Extensions
{
    /**
     * @method \System\Numerics\Matrix3x2 CreateScale(float $xScale, float $yScale, \SixLabors\ImageSharp\PointF $centerPoint)
     * @method \System\Numerics\Matrix3x2 CreateScale(\SixLabors\ImageSharp\SizeF $scales, \SixLabors\ImageSharp\PointF $centerPoint)
     * @method \System\Numerics\Matrix3x2 CreateScale(float $scale, \SixLabors\ImageSharp\PointF $centerPoint)
     * @method \System\Numerics\Matrix3x2 CreateSkewDegrees(float $degreesX, float $degreesY, \SixLabors\ImageSharp\PointF $centerPoint)
     * @method \System\Numerics\Matrix3x2 CreateRotationDegrees(float $degrees, \SixLabors\ImageSharp\PointF $centerPoint)
     */
    /**
     * Creates a translation matrix from the given vector.
     * @param \SixLabors\ImageSharp\PointF $position The translation position.
     * @return \System\Numerics\Matrix3x2 A translation matrix.
     */
    public static function CreateTranslation($position) {}

    /**
     * Creates a scale matrix from the given vector scale.
     * @param \SixLabors\ImageSharp\SizeF $scales The scale to use.
     * @return \System\Numerics\Matrix3x2 A scaling matrix.
     */
    public static function CreateScale($scales) {}

    /**
     * Creates a skew matrix from the given angles in degrees.
     * @param float $degreesX The X angle, in degrees.
     * @param float $degreesY The Y angle, in degrees.
     * @return \System\Numerics\Matrix3x2 A skew matrix.
     */
    public static function CreateSkewDegrees($degreesX, $degreesY) {}

    /**
     * Creates a skew matrix from the given angles in radians and a center point.
     * @param float $radiansX The X angle, in radians.
     * @param float $radiansY The Y angle, in radians.
     * @param \SixLabors\ImageSharp\PointF $centerPoint The center point.
     * @return \System\Numerics\Matrix3x2 A skew matrix.
     */
    public static function CreateSkew($radiansX, $radiansY, $centerPoint) {}

    /**
     * Creates a rotation matrix using the given rotation in degrees.
     * @param float $degrees The amount of rotation, in degrees.
     * @return \System\Numerics\Matrix3x2 A rotation matrix.
     */
    public static function CreateRotationDegrees($degrees) {}

    /**
     * Creates a rotation matrix using the given rotation in radians and a center point.
     * @param float $radians The amount of rotation, in radians.
     * @param \SixLabors\ImageSharp\PointF $centerPoint The center point.
     * @return \System\Numerics\Matrix3x2 A rotation matrix.
     */
    public static function CreateRotation($radians, $centerPoint) {}

}
