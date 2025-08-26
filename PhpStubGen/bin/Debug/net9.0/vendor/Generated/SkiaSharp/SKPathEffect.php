<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPathEffect
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base class for objects in the  that affect the geometry of a drawing primitive before it is transformed by the canvas' matrix and drawn.
 */
class SKPathEffect extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @method \SkiaSharp\SKPathEffect CreateTrim(float $start, float $stop, \SkiaSharp\SKTrimPathEffectMode $mode)
     */
    /**
     * Creates a compound path effect.
     * @param \SkiaSharp\SKPathEffect $outer The outer (second) path effect to apply.
     * @param \SkiaSharp\SKPathEffect $inner The inner (first) path effect to apply.
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function CreateCompose($outer, $inner) {}

    /**
     * Creates a compound path effect.
     * @param \SkiaSharp\SKPathEffect $first The first path effect to apply.
     * @param \SkiaSharp\SKPathEffect $second The second path effect to apply.
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function CreateSum($first, $second) {}

    /**
     * Creates a "jitter" path effect by chopping a path into discrete segments, and randomly displacing them.
     * @param float $segLength The length of the segments to break the path into.
     * @param float $deviation The maximum distance to move the point away from the original path.
     * @param int $seedAssist The randomizer seed to use.
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function CreateDiscrete($segLength, $deviation, $seedAssist = null) {}

    /**
     * Creates a path effect that can turn sharp corners into various treatments (e.g. rounded corners).
     * @param float $radius The radius to use, must be > 0 to have an effect.
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function CreateCorner($radius) {}

    /**
     * Creates a dash path effect by replicating the specified path.
     * @param \SkiaSharp\SKPath $path The path to replicate (dash).
     * @param float $advance The space between instances of path.
     * @param float $phase The distance (mod advance) along path for its initial position.
     * @param \SkiaSharp\SKPath1DPathEffectStyle $style How to transform path at each point (based on the current position and tangent).
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function Create1DPath($path, $advance, $phase, $style) {}

    /**
     * Creates a dash path effect by replacing the path with a solid line.
     * @param float $width The width of the line.
     * @param \SkiaSharp\SKMatrix $matrix The matrix.
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function Create2DLine($width, $matrix) {}

    /**
     * Stamp the specified path to fill the shape, using the matrix to define the latice.
     * @param \SkiaSharp\SKMatrix $matrix The matrix.
     * @param \SkiaSharp\SKPath $path The path.
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function Create2DPath($matrix, $path) {}

    /**
     * Creates a dash path effect by specifying the dash intervals.
     * @param array $intervals The definition of the dash pattern via an even number of entries.
     * @param float $phase The offset into the intervals array. (mod the sum of all of the intervals).
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function CreateDash($intervals, $phase) {}

    /**
     * Creates a path effect that trims the path.
     * @param float $start The start path offset between [0, 1] - inclusive.
     * @param float $stop The stop path offset between [0, 1] - inclusive.
     * @return \SkiaSharp\SKPathEffect Returns the new , or null on error.
     */
    public static function CreateTrim($start, $stop) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
