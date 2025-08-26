<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Outliner
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Path extensions to generate outlines of paths.
 */
abstract class Outliner
{
    /**
     * @method \SixLabors\ImageSharp\Drawing\IPath GenerateOutline(\SixLabors\ImageSharp\Drawing\IPath $path, float $width, array $pattern)
     * @method \SixLabors\ImageSharp\Drawing\IPath GenerateOutline(\SixLabors\ImageSharp\Drawing\IPath $path, float $width, array $pattern, bool $startOff)
     * @method \SixLabors\ImageSharp\Drawing\IPath GenerateOutline(\SixLabors\ImageSharp\Drawing\IPath $path, float $width, \SixLabors\ImageSharp\Drawing\JointStyle $jointStyle, \SixLabors\ImageSharp\Drawing\EndCapStyle $endCapStyle)
     */
    /**
     * Generates a solid outline of the path.
     * @param \SixLabors\ImageSharp\Drawing\IPath $path the path to outline
     * @param float $width The final width outline
     * @return \SixLabors\ImageSharp\Drawing\IPath A new path representing the outline.
     */
    public static function GenerateOutline($path, $width) {}

}
