<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Region
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a region of an image.
 */
abstract class Region
{
    /**
     * @var int
     * Gets the maximum number of intersections to could be returned.
     */
    public $MaxIntersections;

    /**
     * @var \SixLabors\ImageSharp\Rectangle
     * Gets the bounding box that entirely surrounds this region.
     */
    public $Bounds;

}
