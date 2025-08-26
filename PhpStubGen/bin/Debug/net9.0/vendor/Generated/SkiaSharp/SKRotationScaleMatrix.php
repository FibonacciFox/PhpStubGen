<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKRotationScaleMatrix
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * To be added.
 */
class SKRotationScaleMatrix extends \System\ValueType
{
    /**
     * @var float
     * To be added.
     */
    public $SCos;

    /**
     * @var float
     * To be added.
     */
    public $SSin;

    /**
     * @var float
     * To be added.
     */
    public $TX;

    /**
     * @var float
     * To be added.
     */
    public $TY;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKRotationScaleMatrix $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

    /**
     * To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public function ToMatrix() {}

    /**
     * To be added.
     * @param float $scale To be added.
     * @param float $degrees To be added.
     * @param float $tx To be added.
     * @param float $ty To be added.
     * @param float $anchorX To be added.
     * @param float $anchorY To be added.
     * @return \SkiaSharp\SKRotationScaleMatrix To be added.
     */
    public static function CreateDegrees($scale, $degrees, $tx, $ty, $anchorX, $anchorY) {}

    /**
     * To be added.
     * @param float $scale To be added.
     * @param float $radians To be added.
     * @param float $tx To be added.
     * @param float $ty To be added.
     * @param float $anchorX To be added.
     * @param float $anchorY To be added.
     * @return \SkiaSharp\SKRotationScaleMatrix To be added.
     */
    public static function Create($scale, $radians, $tx, $ty, $anchorX, $anchorY) {}

    /**
     * To be added.
     * @return \SkiaSharp\SKRotationScaleMatrix To be added.
     */
    public static function CreateIdentity() {}

    /**
     * To be added.
     * @param float $x To be added.
     * @param float $y To be added.
     * @return \SkiaSharp\SKRotationScaleMatrix To be added.
     */
    public static function CreateTranslation($x, $y) {}

    /**
     * To be added.
     * @param float $s To be added.
     * @return \SkiaSharp\SKRotationScaleMatrix To be added.
     */
    public static function CreateScale($s) {}

    /**
     * To be added.
     * @param float $radians To be added.
     * @param float $anchorX To be added.
     * @param float $anchorY To be added.
     * @return \SkiaSharp\SKRotationScaleMatrix To be added.
     */
    public static function CreateRotation($radians, $anchorX, $anchorY) {}

    /**
     * To be added.
     * @param float $degrees To be added.
     * @param float $anchorX To be added.
     * @param float $anchorY To be added.
     * @return \SkiaSharp\SKRotationScaleMatrix To be added.
     */
    public static function CreateRotationDegrees($degrees, $anchorX, $anchorY) {}

}
