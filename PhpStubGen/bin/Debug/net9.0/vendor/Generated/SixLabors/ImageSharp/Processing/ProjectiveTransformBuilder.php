<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Processing.ProjectiveTransformBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A helper class for constructing  instances for use in projective transforms.
 */
class ProjectiveTransformBuilder
{
    /**
     * @method \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder PrependScale(\SixLabors\ImageSharp\SizeF $scale)
     * @method \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder PrependScale(\System\Numerics\Vector2 $scales)
     * @method \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder AppendScale(\SixLabors\ImageSharp\SizeF $scales)
     * @method \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder AppendScale(\System\Numerics\Vector2 $scales)
     * @method \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder PrependSkewRadians(float $radiansX, float $radiansY, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder AppendSkewRadians(float $radiansX, float $radiansY, \System\Numerics\Vector2 $origin)
     * @method \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder PrependTranslation(\System\Numerics\Vector2 $position)
     * @method \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder AppendTranslation(\System\Numerics\Vector2 $position)
     * @method \System\Numerics\Matrix4x4 BuildMatrix(\SixLabors\ImageSharp\Rectangle $sourceRectangle)
     */
    /**
     * Prepends a matrix that performs a tapering projective transform.
     * @param \SixLabors\ImageSharp\Processing\TaperSide $side An enumeration that indicates the side of the rectangle that tapers.
     * @param \SixLabors\ImageSharp\Processing\TaperCorner $corner An enumeration that indicates on which corners to taper the rectangle.
     * @param float $fraction The amount to taper.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function PrependTaper($side, $corner, $fraction) {}

    /**
     * Appends a matrix that performs a tapering projective transform.
     * @param \SixLabors\ImageSharp\Processing\TaperSide $side An enumeration that indicates the side of the rectangle that tapers.
     * @param \SixLabors\ImageSharp\Processing\TaperCorner $corner An enumeration that indicates on which corners to taper the rectangle.
     * @param float $fraction The amount to taper.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function AppendTaper($side, $corner, $fraction) {}

    /**
     * Prepends a centered rotation matrix using the given rotation in degrees.
     * @param float $degrees The amount of rotation, in degrees.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function PrependRotationDegrees($degrees) {}

    /**
     * Prepends a centered rotation matrix using the given rotation in radians.
     * @param float $radians The amount of rotation, in radians.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function PrependRotationRadians($radians) {}

    /**
     * Appends a centered rotation matrix using the given rotation in degrees.
     * @param float $degrees The amount of rotation, in degrees.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function AppendRotationDegrees($degrees) {}

    /**
     * Appends a centered rotation matrix using the given rotation in radians.
     * @param float $radians The amount of rotation, in radians.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function AppendRotationRadians($radians) {}

    /**
     * Prepends a scale matrix from the given uniform scale.
     * @param float $scale The uniform scale.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function PrependScale($scale) {}

    /**
     * Appends a scale matrix from the given uniform scale.
     * @param float $scale The uniform scale.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function AppendScale($scale) {}

    /**
     * Prepends a centered skew matrix from the give angles in radians.
     * @param float $radiansX The X angle, in radians.
     * @param float $radiansY The Y angle, in radians.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function PrependSkewRadians($radiansX, $radiansY) {}

    /**
     * Prepends a skew matrix using the given angles in degrees at the given origin.
     * @param float $degreesX The X angle, in degrees.
     * @param float $degreesY The Y angle, in degrees.
     * @param \System\Numerics\Vector2 $origin The skew origin point.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function PrependSkewDegrees($degreesX, $degreesY, $origin) {}

    /**
     * Appends a centered skew matrix from the give angles in radians.
     * @param float $radiansX The X angle, in radians.
     * @param float $radiansY The Y angle, in radians.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function AppendSkewRadians($radiansX, $radiansY) {}

    /**
     * Appends a skew matrix using the given angles in degrees at the given origin.
     * @param float $degreesX The X angle, in degrees.
     * @param float $degreesY The Y angle, in degrees.
     * @param \System\Numerics\Vector2 $origin The skew origin point.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function AppendSkewDegrees($degreesX, $degreesY, $origin) {}

    /**
     * Prepends a translation matrix from the given vector.
     * @param \SixLabors\ImageSharp\PointF $position The translation position.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function PrependTranslation($position) {}

    /**
     * Appends a translation matrix from the given vector.
     * @param \SixLabors\ImageSharp\PointF $position The translation position.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function AppendTranslation($position) {}

    /**
     * Prepends a raw matrix.
     * @param \System\Numerics\Matrix4x4 $matrix The matrix to prepend.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function PrependMatrix($matrix) {}

    /**
     * Appends a raw matrix.
     * @param \System\Numerics\Matrix4x4 $matrix The matrix to append.
     * @return \SixLabors\ImageSharp\Processing\ProjectiveTransformBuilder The .
     */
    public function AppendMatrix($matrix) {}

    /**
     * Returns the combined matrix for a given source size.
     * @param \SixLabors\ImageSharp\Size $sourceSize The source image size.
     * @return \System\Numerics\Matrix4x4 The .
     */
    public function BuildMatrix($sourceSize) {}

}
