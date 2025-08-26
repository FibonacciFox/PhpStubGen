<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SK3dView
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A utility class that can be used to create 3D transformations.
 */
class SK3dView extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var \SkiaSharp\SKMatrix
     * Gets the current transformation as a matrix.
     */
    public $Matrix;

    /**
     * Saves the current transformation so that it can be restored later using .
     * @return void
     */
    public function Save() {}

    /**
     * Restores the transformation to the last saved with .
     * @return void
     */
    public function Restore() {}

    /**
     * Translates the transformation.
     * @param float $x The amount to translate by along the x-axis.
     * @param float $y The amount to translate by along the y-axis.
     * @param float $z The amount to translate by along the z-axis.
     * @return void
     */
    public function Translate($x, $y, $z) {}

    /**
     * Translates the transformation along the x-axis.
     * @param float $x The amount to translate by.
     * @return void
     */
    public function TranslateX($x) {}

    /**
     * Translates the transformation along the y-axis.
     * @param float $y The amount to translate by.
     * @return void
     */
    public function TranslateY($y) {}

    /**
     * Translates the transformation along the z-axis.
     * @param float $z The amount to translate by.
     * @return void
     */
    public function TranslateZ($z) {}

    /**
     * Rotates the transformation along the x-axis by the specified degrees.
     * @param float $degrees The degrees to rotate by.
     * @return void
     */
    public function RotateXDegrees($degrees) {}

    /**
     * Rotates the transformation along the y-axis by the specified degrees.
     * @param float $degrees The degrees to rotate by.
     * @return void
     */
    public function RotateYDegrees($degrees) {}

    /**
     * Rotates the transformation along the z-axis by the specified degrees.
     * @param float $degrees The degrees to rotate by.
     * @return void
     */
    public function RotateZDegrees($degrees) {}

    /**
     * Rotates the transformation along the x-axis by the specified radians.
     * @param float $radians The radians to rotate by.
     * @return void
     */
    public function RotateXRadians($radians) {}

    /**
     * Rotates the transformation along the y-axis by the specified radians.
     * @param float $radians The radians to rotate by.
     * @return void
     */
    public function RotateYRadians($radians) {}

    /**
     * Rotates the transformation along the z-axis by the specified radians.
     * @param float $radians The radians to rotate by.
     * @return void
     */
    public function RotateZRadians($radians) {}

    /**
     * Returns the dot product of the current transformation and the specified normal.
     * @param float $dx The x-axis of the normal.
     * @param float $dy The y-axis of the normal.
     * @param float $dz The z-axis of the normal.
     * @return float Returns the dot product.
     */
    public function DotWithNormal($dx, $dy, $dz) {}

    /**
     * Applies the current transformation to the specified canvas.
     * @param \SkiaSharp\SKCanvas $canvas The canvas to apply the transformation to.
     * @return void
     */
    public function ApplyToCanvas($canvas) {}

}
