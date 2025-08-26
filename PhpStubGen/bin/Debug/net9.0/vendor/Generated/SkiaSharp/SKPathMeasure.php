<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPathMeasure
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a type that can be used to calculate the length of, and segments of, a path.
 */
class SKPathMeasure extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var float
     * Gets the total length of the current contour, or 0 if no path is associated.
     */
    public $Length;

    /**
     * @var bool
     * Gets a value indicating if the current contour is closed.
     */
    public $IsClosed;

    /**
     * @method void SetPath(\SkiaSharp\SKPath $path, bool $forceClosed)
     * @method bool GetSegment(float $start, float $stop, \SkiaSharp\SKPath $dst, bool $startWithMoveTo)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKPath $path To be added.
     * @return void
     */
    public function SetPath($path) {}

    /**
     * To be added.
     * @param float $distance To be added.
     * @return \SkiaSharp\SKPoint To be added.
     */
    public function GetPosition($distance) {}

    /**
     * To be added.
     * @param float $distance To be added.
     * @return \SkiaSharp\SKPoint To be added.
     */
    public function GetTangent($distance) {}

    /**
     * To be added.
     * @param float $distance To be added.
     * @param \SkiaSharp\SKPathMeasureMatrixFlags $flags To be added.
     * @return \SkiaSharp\SKMatrix To be added.
     */
    public function GetMatrix($distance, $flags) {}

    /**
     * To be added.
     * @param float $start To be added.
     * @param float $stop To be added.
     * @param bool $startWithMoveTo To be added.
     * @return \SkiaSharp\SKPath To be added.
     */
    public function GetSegment($start, $stop, $startWithMoveTo) {}

    /**
     * Move to the next contour in the path.
     * @return bool Returns true if another one exists, otherwise false.
     */
    public function NextContour() {}

}
