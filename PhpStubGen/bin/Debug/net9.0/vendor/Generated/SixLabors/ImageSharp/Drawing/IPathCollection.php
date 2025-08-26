<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.IPathCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a logic path that can be drawn
 */
interface IPathCollection
{
    /**
     * @property \SixLabors\ImageSharp\RectangleF $Bounds Gets the bounds enclosing the path
     */
    /**
     * Transforms the path using the specified matrix.
     * @param \System\Numerics\Matrix3x2 $matrix The matrix.
     * @return \SixLabors\ImageSharp\Drawing\IPathCollection A new path with the matrix applied to it.
     */
    public function Transform($matrix);

}
