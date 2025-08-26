<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.Pens
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a collection of common Pen styles
 */
abstract class Pens
{
    /**
     * @method \SixLabors\ImageSharp\Drawing\Processing\Pen Solid(\SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $width)
     * @method \SixLabors\ImageSharp\Drawing\Processing\Pen Dash(\SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $width)
     * @method \SixLabors\ImageSharp\Drawing\Processing\Pen Dot(\SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $width)
     * @method \SixLabors\ImageSharp\Drawing\Processing\Pen DashDot(\SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $width)
     * @method \SixLabors\ImageSharp\Drawing\Processing\Pen DashDotDot(\SixLabors\ImageSharp\Drawing\Processing\IBrush $brush, float $width)
     */
    /**
     * Create a solid pen with out any drawing patterns
     * @param \SixLabors\ImageSharp\Color $color The color.
     * @param float $width The width.
     * @return \SixLabors\ImageSharp\Drawing\Processing\Pen The Pen
     */
    public static function Solid($color, $width) {}

    /**
     * Create a pen with a 'Dash' drawing patterns
     * @param \SixLabors\ImageSharp\Color $color The color.
     * @param float $width The width.
     * @return \SixLabors\ImageSharp\Drawing\Processing\Pen The Pen
     */
    public static function Dash($color, $width) {}

    /**
     * Create a pen with a 'Dot' drawing patterns
     * @param \SixLabors\ImageSharp\Color $color The color.
     * @param float $width The width.
     * @return \SixLabors\ImageSharp\Drawing\Processing\Pen The Pen
     */
    public static function Dot($color, $width) {}

    /**
     * Create a pen with a 'Dash Dot' drawing patterns
     * @param \SixLabors\ImageSharp\Color $color The color.
     * @param float $width The width.
     * @return \SixLabors\ImageSharp\Drawing\Processing\Pen The Pen
     */
    public static function DashDot($color, $width) {}

    /**
     * Create a pen with a 'Dash Dot Dot' drawing patterns
     * @param \SixLabors\ImageSharp\Color $color The color.
     * @param float $width The width.
     * @return \SixLabors\ImageSharp\Drawing\Processing\Pen The Pen
     */
    public static function DashDotDot($color, $width) {}

}
