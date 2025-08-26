<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKVertices
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an immutable set of vertex data that can be used with .
 */
class SKVertices extends \SkiaSharp\SKObject implements \SkiaSharp\ISKNonVirtualReferenceCounted, \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @method \SkiaSharp\SKVertices CreateCopy(\SkiaSharp\SKVertexMode $vmode, array $positions, array $texs, array $colors)
     * @method \SkiaSharp\SKVertices CreateCopy(\SkiaSharp\SKVertexMode $vmode, array $positions, array $texs, array $colors, array $indices)
     */
    /**
     * Creates a new  instance, making a copy of the vertices and related data.
     * @param \SkiaSharp\SKVertexMode $vmode How to interpret the array of vertices.
     * @param array $positions The array of vertices for the mesh.
     * @param array $colors The color for each vertex, to be interpolated across the triangle. May be .
     * @return \SkiaSharp\SKVertices Returns the new  instance.
     */
    public static function CreateCopy($vmode, $positions, $colors) {}

    /**
     * @return void
     */
    public function ReferenceNative() {}

    /**
     * @return void
     */
    public function UnreferenceNative() {}

}
