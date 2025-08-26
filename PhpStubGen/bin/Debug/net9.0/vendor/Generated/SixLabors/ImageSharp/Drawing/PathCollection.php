<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.PathCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A aggregate of s to apply common operations to them.
 */
class PathCollection implements \SixLabors\ImageSharp\Drawing\IPathCollection
{
    /**
     * @var \SixLabors\ImageSharp\RectangleF
     */
    public $Bounds;

    /**
     * @param \System\Numerics\Matrix3x2 $matrix
     * @return \SixLabors\ImageSharp\Drawing\IPathCollection
     */
    public function Transform($matrix) {}

    /**
     * @return \SixLabors\ImageSharp\RectangleF
     */
    public function get_Bounds() {}

}
