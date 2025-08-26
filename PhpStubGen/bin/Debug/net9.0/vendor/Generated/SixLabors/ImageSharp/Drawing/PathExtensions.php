<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.PathExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Convenience methods that can be applied to shapes and paths
 */
abstract class PathExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Drawing\IPath Rotate(\SixLabors\ImageSharp\Drawing\IPath $path, float $radians)
     * @method \SixLabors\ImageSharp\Drawing\IPath RotateDegree(\SixLabors\ImageSharp\Drawing\IPath $shape, float $degrees)
     * @method \SixLabors\ImageSharp\Drawing\IPathCollection Translate(\SixLabors\ImageSharp\Drawing\IPathCollection $path, float $x, float $y)
     * @method \SixLabors\ImageSharp\Drawing\IPath Translate(\SixLabors\ImageSharp\Drawing\IPath $path, \SixLabors\ImageSharp\PointF $position)
     * @method \SixLabors\ImageSharp\Drawing\IPath Translate(\SixLabors\ImageSharp\Drawing\IPath $path, float $x, float $y)
     * @method \SixLabors\ImageSharp\Drawing\IPathCollection Scale(\SixLabors\ImageSharp\Drawing\IPathCollection $path, float $scaleX, float $scaleY)
     * @method \SixLabors\ImageSharp\Drawing\IPath Scale(\SixLabors\ImageSharp\Drawing\IPath $path, float $scaleX, float $scaleY)
     * @method \SixLabors\ImageSharp\Drawing\IPath Scale(\SixLabors\ImageSharp\Drawing\IPath $path, float $scale)
     */
    /**
     * Creates a path rotated by the specified radians around its center.
     * @param \SixLabors\ImageSharp\Drawing\IPathCollection $path The path to rotate.
     * @param float $radians The radians to rotate the path.
     * @return \SixLabors\ImageSharp\Drawing\IPathCollection A  with a rotate transform applied.
     */
    public static function Rotate($path, $radians) {}

    /**
     * Creates a path rotated by the specified degrees around its center.
     * @param \SixLabors\ImageSharp\Drawing\IPathCollection $shape The path to rotate.
     * @param float $degrees The degrees to rotate the path.
     * @return \SixLabors\ImageSharp\Drawing\IPathCollection A  with a rotate transform applied.
     */
    public static function RotateDegree($shape, $degrees) {}

    /**
     * Creates a path translated by the supplied postion
     * @param \SixLabors\ImageSharp\Drawing\IPathCollection $path The path to translate.
     * @param \SixLabors\ImageSharp\PointF $position The translation position.
     * @return \SixLabors\ImageSharp\Drawing\IPathCollection A  with a translate transform applied.
     */
    public static function Translate($path, $position) {}

    /**
     * Creates a path translated by the supplied postion
     * @param \SixLabors\ImageSharp\Drawing\IPathCollection $path The path to translate.
     * @param float $scale The amount to scale along both the x and y axis.
     * @return \SixLabors\ImageSharp\Drawing\IPathCollection A  with a translate transform applied.
     */
    public static function Scale($path, $scale) {}

}
