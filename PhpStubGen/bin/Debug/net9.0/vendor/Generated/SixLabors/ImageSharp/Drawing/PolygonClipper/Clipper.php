<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\PolygonClipper;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.PolygonClipper.Clipper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Library to clip polygons.
 */
class Clipper
{
    /**
     * Executes the specified clip type.
     * @return array Returns the  array containing the converted polygons.
     */
    public function GenerateClippedShapes() {}

    /**
     * Adds the paths.
     * @param array $paths The paths.
     * @return void
     */
    public function AddPaths($paths) {}

    /**
     * Adds the path.
     * @param \SixLabors\ImageSharp\Drawing\IPath $path The path.
     * @param \SixLabors\ImageSharp\Drawing\PolygonClipper\ClippingType $clippingType The clipping type.
     * @return void
     */
    public function AddPath($path, $clippingType) {}

}
