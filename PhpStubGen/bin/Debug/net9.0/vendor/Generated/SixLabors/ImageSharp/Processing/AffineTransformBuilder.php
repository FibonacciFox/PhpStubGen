<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.AffineTransformBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A helper class for constructing  instances for use in affine transforms.
 */
class AffineTransformBuilder
{
    /**
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder PrependRotationDegrees(float $degrees, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder PrependRotationRadians(float $radians, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder AppendRotationDegrees(float $degrees, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder AppendRotationRadians(float $radians, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder PrependScale(\SixLabors\ImageSharp\SizeF $scale)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder PrependScale(\System\Numerics\Vector2 $scales)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder AppendScale(\SixLabors\ImageSharp\SizeF $scales)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder AppendScale(\System\Numerics\Vector2 $scales)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder PrependSkewDegrees(float $degreesX, float $degreesY, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder PrependSkewRadians(float $radiansX, float $radiansY, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder AppendSkewDegrees(float $degreesX, float $degreesY, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder AppendSkewRadians(float $radiansX, float $radiansY, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder PrependTranslation(\System\Numerics\Vector2 $position)
     * @method \SixLabors\ImageSharp\Processing\AffineTransformBuilder AppendTranslation(\System\Numerics\Vector2 $position)
     * @method \System\Numerics\Matrix3x2 BuildMatrix(\SixLabors\ImageSharp\Rectangle $sourceRectangle)
     */
    /**
     * Prepends a rotation matrix using the given rotation angle in degrees and the image center point as rotation center.
     * @param float $degrees The amount of rotation, in degrees.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function PrependRotationDegrees($degrees) {}

    /**
     * Prepends a rotation matrix using the given rotation angle in radians and the image center point as rotation center.
     * @param float $radians The amount of rotation, in radians.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function PrependRotationRadians($radians) {}

    /**
     * Appends a rotation matrix using the given rotation angle in degrees and the image center point as rotation center.
     * @param float $degrees The amount of rotation, in degrees.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function AppendRotationDegrees($degrees) {}

    /**
     * Appends a rotation matrix using the given rotation angle in radians and the image center point as rotation center.
     * @param float $radians The amount of rotation, in radians.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function AppendRotationRadians($radians) {}

    /**
     * Prepends a scale matrix from the given uniform scale.
     * @param float $scale The uniform scale.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function PrependScale($scale) {}

    /**
     * Appends a scale matrix from the given uniform scale.
     * @param float $scale The uniform scale.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function AppendScale($scale) {}

    /**
     * Prepends a centered skew matrix from the give angles in degrees.
     * @param float $degreesX The X angle, in degrees.
     * @param float $degreesY The Y angle, in degrees.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function PrependSkewDegrees($degreesX, $degreesY) {}

    /**
     * Prepends a centered skew matrix from the give angles in radians.
     * @param float $radiansX The X angle, in radians.
     * @param float $radiansY The Y angle, in radians.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function PrependSkewRadians($radiansX, $radiansY) {}

    /**
     * Appends a centered skew matrix from the give angles in degrees.
     * @param float $degreesX The X angle, in degrees.
     * @param float $degreesY The Y angle, in degrees.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function AppendSkewDegrees($degreesX, $degreesY) {}

    /**
     * Appends a centered skew matrix from the give angles in radians.
     * @param float $radiansX The X angle, in radians.
     * @param float $radiansY The Y angle, in radians.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function AppendSkewRadians($radiansX, $radiansY) {}

    /**
     * Prepends a translation matrix from the given vector.
     * @param \SixLabors\ImageSharp\PointF $position The translation position.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function PrependTranslation($position) {}

    /**
     * Appends a translation matrix from the given vector.
     * @param \SixLabors\ImageSharp\PointF $position The translation position.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function AppendTranslation($position) {}

    /**
     * Prepends a raw matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix to prepend.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function PrependMatrix($matrix) {}

    /**
     * Appends a raw matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix to append.
     * @return \SixLabors\ImageSharp\Processing\AffineTransformBuilder The .
     */
    public function AppendMatrix($matrix) {}

    /**
     * Returns the combined matrix for a given source size.
     * @param \SixLabors\ImageSharp\Size $sourceSize The source image size.
     * @return \System\Numerics\Matrix3x2 The .
     */
    public function BuildMatrix($sourceSize) {}

}
