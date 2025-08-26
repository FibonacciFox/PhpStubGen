<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.Brushes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A collection of methods for creating generic brushes.
 */
abstract class Brushes
{
    /**
     * @method \SixLabors\ImageSharp\Drawing\Processing\PatternBrush Percent10(\SixLabors\ImageSharp\Color $foreColor, \SixLabors\ImageSharp\Color $backColor)
     * @method \SixLabors\ImageSharp\Drawing\Processing\PatternBrush Percent20(\SixLabors\ImageSharp\Color $foreColor, \SixLabors\ImageSharp\Color $backColor)
     * @method \SixLabors\ImageSharp\Drawing\Processing\PatternBrush Horizontal(\SixLabors\ImageSharp\Color $foreColor, \SixLabors\ImageSharp\Color $backColor)
     * @method \SixLabors\ImageSharp\Drawing\Processing\PatternBrush Min(\SixLabors\ImageSharp\Color $foreColor, \SixLabors\ImageSharp\Color $backColor)
     * @method \SixLabors\ImageSharp\Drawing\Processing\PatternBrush Vertical(\SixLabors\ImageSharp\Color $foreColor, \SixLabors\ImageSharp\Color $backColor)
     * @method \SixLabors\ImageSharp\Drawing\Processing\PatternBrush ForwardDiagonal(\SixLabors\ImageSharp\Color $foreColor, \SixLabors\ImageSharp\Color $backColor)
     * @method \SixLabors\ImageSharp\Drawing\Processing\PatternBrush BackwardDiagonal(\SixLabors\ImageSharp\Color $foreColor, \SixLabors\ImageSharp\Color $backColor)
     */
    /**
     * Create as brush that will paint a solid color
     * @param \SixLabors\ImageSharp\Color $color The color.
     * @return \SixLabors\ImageSharp\Drawing\Processing\SolidBrush A New
     */
    public static function Solid($color) {}

    /**
     * Create as brush that will paint a Percent10 Hatch Pattern with the specified colors
     * @param \SixLabors\ImageSharp\Color $foreColor Color of the foreground.
     * @return \SixLabors\ImageSharp\Drawing\Processing\PatternBrush A New
     */
    public static function Percent10($foreColor) {}

    /**
     * Create as brush that will paint a Percent20 Hatch Pattern with the specified foreground color and a transparent background.
     * @param \SixLabors\ImageSharp\Color $foreColor Color of the foreground.
     * @return \SixLabors\ImageSharp\Drawing\Processing\PatternBrush A New
     */
    public static function Percent20($foreColor) {}

    /**
     * Create as brush that will paint a Horizontal Hatch Pattern with the specified foreground color and a transparent background.
     * @param \SixLabors\ImageSharp\Color $foreColor Color of the foreground.
     * @return \SixLabors\ImageSharp\Drawing\Processing\PatternBrush A New
     */
    public static function Horizontal($foreColor) {}

    /**
     * Create as brush that will paint a Min Hatch Pattern with the specified foreground color and a transparent background.
     * @param \SixLabors\ImageSharp\Color $foreColor Color of the foreground.
     * @return \SixLabors\ImageSharp\Drawing\Processing\PatternBrush A New
     */
    public static function Min($foreColor) {}

    /**
     * Create as brush that will paint a Vertical Hatch Pattern with the specified foreground color and a transparent background.
     * @param \SixLabors\ImageSharp\Color $foreColor Color of the foreground.
     * @return \SixLabors\ImageSharp\Drawing\Processing\PatternBrush A New
     */
    public static function Vertical($foreColor) {}

    /**
     * Create as brush that will paint a Forward Diagonal Hatch Pattern with the specified foreground color and a transparent background.
     * @param \SixLabors\ImageSharp\Color $foreColor Color of the foreground.
     * @return \SixLabors\ImageSharp\Drawing\Processing\PatternBrush A New
     */
    public static function ForwardDiagonal($foreColor) {}

    /**
     * Create as brush that will paint a Backward Diagonal Hatch Pattern with the specified foreground color and a transparent background.
     * @param \SixLabors\ImageSharp\Color $foreColor Color of the foreground.
     * @return \SixLabors\ImageSharp\Drawing\Processing\PatternBrush A New
     */
    public static function BackwardDiagonal($foreColor) {}

}
