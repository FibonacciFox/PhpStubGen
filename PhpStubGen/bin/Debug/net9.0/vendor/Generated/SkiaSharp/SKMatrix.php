<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKMatrix
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A 3x3 transformation matrix with perspective.
 */
class SKMatrix extends \System\ValueType
{
    /**
     * @var float
     * Gets or sets the scaling in the x-direction.
     */
    public $ScaleX;

    /**
     * @var float
     * Gets or sets the skew in the x-direction.
     */
    public $SkewX;

    /**
     * @var float
     * Get or sets the translation in the x-direction.
     */
    public $TransX;

    /**
     * @var float
     * Gets or sets the skew in the y-direction.
     */
    public $SkewY;

    /**
     * @var float
     * Gets or sets the scaling in the y-direction.
     */
    public $ScaleY;

    /**
     * @var float
     * Get or sets the translation in the y-direction.
     */
    public $TransY;

    /**
     * @var float
     * Gets or sets the x-perspective.
     */
    public $Persp0;

    /**
     * @var float
     * Gets or sets the y-perspective.
     */
    public $Persp1;

    /**
     * @var float
     * Gets or sets the z-perspective.
     */
    public $Persp2;

    /**
     * @var bool
     * To be added.
     */
    public $IsIdentity;

    /**
     * @var array
     * Gets or sets the matrix as a flat array: [ScaleX, SkewX, TransX, SkewY, ScaleY, TransY, Persp0, Persp1, Persp2].
     */
    public $Values;

    /**
     * @var bool
     * To be added.
     */
    public $IsInvertible;

    /**
     * @method bool Equals(\System\Object $obj)
     * @method \SkiaSharp\SKMatrix CreateScale(float $x, float $y, float $pivotX, float $pivotY)
     * @method \SkiaSharp\SKMatrix CreateRotation(float $radians, float $pivotX, float $pivotY)
     * @method \SkiaSharp\SKMatrix CreateRotationDegrees(float $degrees, float $pivotX, float $pivotY)
     * @method \SkiaSharp\SKMatrix MakeScale(float $sx, float $sy, float $pivotX, float $pivotY)
     * @method \SkiaSharp\SKMatrix MakeRotation(float $radians, float $pivotx, float $pivoty)
     * @method \SkiaSharp\SKMatrix MakeRotationDegrees(float $degrees, float $pivotx, float $pivoty)
     * @method \SkiaSharp\SKPoint MapPoint(float $x, float $y)
     * @method void MapPoints(array $result, array $points)
     * @method \SkiaSharp\SKPoint MapVector(float $x, float $y)
     * @method void MapVectors(array $result, array $vectors)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKMatrix $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

    /**
     * Populates the specified array with the matrix values.
     * @param array $values The array to populate.
     * @return void
     */
    public function GetValues($values) {}

    /**
     * To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public static function CreateIdentity() {}

    /**
     * To be added.
     * @param float $x To be added.
     * @param float $y To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public static function CreateTranslation($x, $y) {}

    /**
     * To be added.
     * @param float $x To be added.
     * @param float $y To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public static function CreateScale($x, $y) {}

    /**
     * To be added.
     * @param float $radians To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public static function CreateRotation($radians) {}

    /**
     * To be added.
     * @param float $degrees To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public static function CreateRotationDegrees($degrees) {}

    /**
     * To be added.
     * @param float $x To be added.
     * @param float $y To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public static function CreateSkew($x, $y) {}

    /**
     * To be added.
     * @param float $sx To be added.
     * @param float $sy To be added.
     * @param float $tx To be added.
     * @param float $ty To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public static function CreateScaleTranslation($sx, $sy, $tx, $ty) {}

    /**
     * Creates an identity matrix.
     * @return \SkiaSharp\SKMatrix Returns the new matrix.
     */
    public static function MakeIdentity() {}

    /**
     * Creates a scaling matrix.
     * @param float $sx The scaling in the x-direction.
     * @param float $sy The scaling in the y-direction.
     * @return \SkiaSharp\SKMatrix Returns the new matrix.
     */
    public static function MakeScale($sx, $sy) {}

    /**
     * Creates a translation matrix.
     * @param float $dx The translation/offset in the x-direction.
     * @param float $dy The translation/offset in the y-direction.
     * @return \SkiaSharp\SKMatrix Returns the new matrix.
     */
    public static function MakeTranslation($dx, $dy) {}

    /**
     * Creates a matrix that represents a specific rotation in radians.
     * @param float $radians The angle for the rotation, in radians.
     * @return \SkiaSharp\SKMatrix Returns the new matrix.
     */
    public static function MakeRotation($radians) {}

    /**
     * Creates a matrix that represents a specific rotation in degrees.
     * @param float $degrees The angle for the rotation, in degrees.
     * @return \SkiaSharp\SKMatrix Returns the new matrix.
     */
    public static function MakeRotationDegrees($degrees) {}

    /**
     * Creates a skewing matrix.
     * @param float $sx The skew in the x-direction.
     * @param float $sy The skew in the y-direction.
     * @return \SkiaSharp\SKMatrix Returns the new matrix.
     */
    public static function MakeSkew($sx, $sy) {}

    /**
     * Initializes the matrix to be scale + post-translate.
     * @param float $sx The scaling in the x-direction.
     * @param float $sy The scaling in the y-direction.
     * @param float $tx The translation in the x-direction.
     * @param float $ty The translation in the y-direction.
     * @return void
     */
    public function SetScaleTranslate($sx, $sy, $tx, $ty) {}

    /**
     * To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public function Invert() {}

    /**
     * To be added.
     * @param \SkiaSharp\SKMatrix $first To be added.
     * @param \SkiaSharp\SKMatrix $second To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public static function Concat($first, $second) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKMatrix $matrix To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public function PreConcat($matrix) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKMatrix $matrix To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public function PostConcat($matrix) {}

    /**
     * Applies the matrix to a rectangle.
     * @param \SkiaSharp\SKRect $source The source rectangle to map.
     * @return \SkiaSharp\SKRect Returns the mapped rectangle.
     */
    public function MapRect($source) {}

    /**
     * Applies the matrix to a point.
     * @param \SkiaSharp\SKPoint $point The point to map.
     * @return \SkiaSharp\SKPoint Returns the mapped point.
     */
    public function MapPoint($point) {}

    /**
     * Applies the matrix to an array of points.
     * @param array $points The array of points to be mapped.
     * @return array Returns the new array allocated with the mapped results.
     */
    public function MapPoints($points) {}

    /**
     * To be added.
     * @param \SkiaSharp\SKPoint $vector To be added.
     * @return \SkiaSharp\SKPoint To be added.
     */
    public function MapVector($vector) {}

    /**
     * Applies the matrix to the array of vectors, ignoring translation, and returns the mapped results.
     * @param array $vectors The array of vectors to map.
     * @return array Returns the new array allocated with the mapped results.
     */
    public function MapVectors($vectors) {}

    /**
     * Calculates the mean radius of a circle after it has been mapped by this matrix.
     * @param float $radius The radius to map.
     * @return float Returns the mean radius.
     */
    public function MapRadius($radius) {}

}
