<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKMatrix44
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A 3D, 4x4 matrix.
 */
class SKMatrix44 extends \SkiaSharp\SKObject
{
    /**
     * @var \SkiaSharp\SKMatrix
     * Gets the  equivalent of the current matrix.
     */
    public $Matrix;

    /**
     * @var \SkiaSharp\SKMatrix44TypeMask
     * Gets a bit field describing the transformations the matrix may perform.
     */
    public $Type;

    /**
     * @var bool
     * To be added.
     */
    public $IsInvertible;

    /**
     * @method void ToColumnMajor(array $dst)
     * @method void ToRowMajor(array $dst)
     * @method bool Invert(\SkiaSharp\SKMatrix44 $inverse)
     * @method array MapScalars(float $x, float $y, float $z, float $w)
     * @method void MapScalars(array $srcVector4, array $dstVector4)
     * @method void MapVector2(array $src2, array $dst4)
     */
    /**
     * Creates a new identity matrix.
     * @return \SkiaSharp\SKMatrix44 Returns the new identity matrix.
     */
    public static function CreateIdentity() {}

    /**
     * Creates a new translation matrix.
     * @param float $x The amount, along the x-axis, to translate.
     * @param float $y The amount, along the y-axis, to translate.
     * @param float $z The amount, along the z-axis, to translate.
     * @return \SkiaSharp\SKMatrix44 Returns the new translation matrix.
     */
    public static function CreateTranslate($x, $y, $z) {}

    /**
     * To be added.
     * @param float $x To be added.
     * @param float $y To be added.
     * @param float $z To be added.
     * @return \SkiaSharp\SKMatrix44 To be added.
     */
    public static function CreateTranslation($x, $y, $z) {}

    /**
     * Creates a new scale matrix.
     * @param float $x The amount, along the x-axis, to scale.
     * @param float $y The amount, along the y-axis, to scale.
     * @param float $z The amount, along the z-axis, to scale.
     * @return \SkiaSharp\SKMatrix44 Returns the new scale matrix.
     */
    public static function CreateScale($x, $y, $z) {}

    /**
     * Creates a new rotation matrix.
     * @param float $x The x-axis to rotate around.
     * @param float $y The y-axis to rotate around.
     * @param float $z The z-axis to rotate around.
     * @param float $radians The amount, in radians, to rotate by.
     * @return \SkiaSharp\SKMatrix44 Returns the new rotation matrix.
     */
    public static function CreateRotation($x, $y, $z, $radians) {}

    /**
     * Creates a new rotation matrix.
     * @param float $x The x-axis to rotate around.
     * @param float $y The y-axis to rotate around.
     * @param float $z The z-axis to rotate around.
     * @param float $degrees The amount, in degrees, to rotate by.
     * @return \SkiaSharp\SKMatrix44 Returns the new rotation matrix.
     */
    public static function CreateRotationDegrees($x, $y, $z, $degrees) {}

    /**
     * Creates a new matrix using the values from the row-major array.
     * @param array $src The row-major array containing the values.
     * @return \SkiaSharp\SKMatrix44 Returns the new matrix.
     */
    public static function FromRowMajor($src) {}

    /**
     * Creates a new matrix using the values from the column-major array.
     * @param array $src The column-major array containing the values.
     * @return \SkiaSharp\SKMatrix44 Returns the new matrix.
     */
    public static function FromColumnMajor($src) {}

    /**
     * Converts the current matrix to a column-major array.
     * @return array Returns the new column-major array.
     */
    public function ToColumnMajor() {}

    /**
     * Converts the current matrix to a row-major array.
     * @return array Returns the new row-major array.
     */
    public function ToRowMajor() {}

    /**
     * Determines if the two matrices are equal.
     * @param \SkiaSharp\SKMatrix44 $left The first matrix.
     * @param \SkiaSharp\SKMatrix44 $right The second matrix.
     * @return bool Returns  if the two matrices are equal, otherwise .
     */
    public static function Equal($left, $right) {}

    /**
     * Resets the current matrix to identity.
     * @return void
     */
    public function SetIdentity() {}

    /**
     * Resets the current matrix with the specified column-major values.
     * @param array $src The array containing the new, column-major values.
     * @return void
     */
    public function SetColumnMajor($src) {}

    /**
     * Resets the current matrix with the specified row-major values.
     * @param array $src The array containing the new, row-major values.
     * @return void
     */
    public function SetRowMajor($src) {}

    /**
     * To be added.
     * @param array $src To be added.
     * @return void
     */
    public function Set3x3ColumnMajor($src) {}

    /**
     * To be added.
     * @param array $src To be added.
     * @return void
     */
    public function Set3x3RowMajor($src) {}

    /**
     * Resets the current matrix to a translation matrix.
     * @param float $dx The amount, along the x-axis, to translate.
     * @param float $dy The amount, along the y-axis, to translate.
     * @param float $dz The amount, along the y-axis, to translate.
     * @return void
     */
    public function SetTranslate($dx, $dy, $dz) {}

    /**
     * Resets the current matrix to a scale matrix.
     * @param float $sx The amount, along the x-axis, to scale.
     * @param float $sy The amount, along the y-axis, to scale.
     * @param float $sz The amount, along the z-axis, to scale.
     * @return void
     */
    public function SetScale($sx, $sy, $sz) {}

    /**
     * Resets the current matrix to a rotation matrix.
     * @param float $x The x-axis to rotate around.
     * @param float $y The y-axis to rotate around.
     * @param float $z The z-axis to rotate around.
     * @param float $degrees The amount, in degrees, to rotate by.
     * @return void
     */
    public function SetRotationAboutDegrees($x, $y, $z, $degrees) {}

    /**
     * Resets the current matrix to a rotation matrix.
     * @param float $x The x-axis to rotate around.
     * @param float $y The y-axis to rotate around.
     * @param float $z The z-axis to rotate around.
     * @param float $radians The amount, in radians, to rotate by.
     * @return void
     */
    public function SetRotationAbout($x, $y, $z, $radians) {}

    /**
     * Resets the current matrix to a rotation matrix, without checking to see if the specified vector is unit-length.
     * @param float $x The x-axis to rotate around.
     * @param float $y The y-axis to rotate around.
     * @param float $z The z-axis to rotate around.
     * @param float $radians The amount, in radians, to rotate by.
     * @return void
     */
    public function SetRotationAboutUnit($x, $y, $z, $radians) {}

    /**
     * Reset the current matrix with the values from the concatenation of the specified matrices.
     * @param \SkiaSharp\SKMatrix44 $a The first matrix.
     * @param \SkiaSharp\SKMatrix44 $b The second matrix.
     * @return void
     */
    public function SetConcat($a, $b) {}

    /**
     * Pre-translates the current matrix with the specified translation.
     * @param float $dx The amount, along the x-axis, to translate.
     * @param float $dy The amount, along the y-axis, to translate.
     * @param float $dz The amount, along the z-axis, to translate.
     * @return void
     */
    public function PreTranslate($dx, $dy, $dz) {}

    /**
     * Post-translates the current matrix with the specified stranslationale.
     * @param float $dx The amount, along the x-axis, to translate.
     * @param float $dy The amount, along the y-axis, to translate.
     * @param float $dz The amount, along the z-axis, to translate.
     * @return void
     */
    public function PostTranslate($dx, $dy, $dz) {}

    /**
     * Pre-scales the current matrix with the specified scale.
     * @param float $sx The amount, along the x-axis, to scale.
     * @param float $sy The amount, along the y-axis, to scale.
     * @param float $sz The amount, along the z-axis, to scale.
     * @return void
     */
    public function PreScale($sx, $sy, $sz) {}

    /**
     * Post-scales the current matrix with the specified scale.
     * @param float $sx The amount, along the x-axis, to scale.
     * @param float $sy The amount, along the y-axis, to scale.
     * @param float $sz The amount, along the z-axis, to scale.
     * @return void
     */
    public function PostScale($sx, $sy, $sz) {}

    /**
     * Pre-concatenates the matrix with the specified matrix.
     * @param \SkiaSharp\SKMatrix44 $m The matrix to concatenate.
     * @return void
     */
    public function PreConcat($m) {}

    /**
     * Post-concatenates the current matrix with the specified matrix.
     * @param \SkiaSharp\SKMatrix44 $m The matrix to concatenate.
     * @return void
     */
    public function PostConcat($m) {}

    /**
     * Creates an inverted matrix from the current matrix.
     * @return \SkiaSharp\SKMatrix44 Returns the inverted matrix if it is invertible, otherwise .
     */
    public function Invert() {}

    /**
     * Transposes the current matrix.
     * @return void
     */
    public function Transpose() {}

    /**
     * Applies the matrix to a vector.
     * @param array $srcVector4 The vector to map. The vector must have exactly 4 items.
     * @return array Returns a new vector with the matrix applied.
     */
    public function MapScalars($srcVector4) {}

    /**
     * Applies the matrix to a point.
     * @param \SkiaSharp\SKPoint $src The point to map.
     * @return \SkiaSharp\SKPoint Returns a new point with the matrix applied.
     */
    public function MapPoint($src) {}

    /**
     * Applies the matrix to an array of points.
     * @param array $src The points to map.
     * @return array Returns a new array of points with the matrix applied.
     */
    public function MapPoints($src) {}

    /**
     * Applies the matrix to a series of [x, y] pairs, returning the [x', y', z', w'] result.
     * @param array $src2 The array of [x, y] pairs. The array must have an entry count of a multiple of 2.
     * @return array Returns the resulting [x', y', z', w'] sets.
     */
    public function MapVector2($src2) {}

    /**
     * Determines if transforming an axis-aligned square in 2D by this matrix will produce another 2D, axis-aligned square.
     * @param float $epsilon The amount of error to allow for when determining axis-alignment.
     * @return bool Returns  if the matrix preserves 2D axis alignment, otherwise .
     */
    public function Preserves2DAxisAlignment($epsilon) {}

    /**
     * Calculates the determinant of the matrix.
     * @return float Returns the determinant.
     */
    public function Determinant() {}

}
