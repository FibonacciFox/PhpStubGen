<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKNWayCanvas
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A type of  that draws to multiple canvases at the same time.
 */
class SKNWayCanvas extends \SkiaSharp\SKNoDrawCanvas
{
    /**
     * @param \SkiaSharp\SKCanvas $canvas The canvas to add.
     * @return void
     */
    public function AddCanvas($canvas) {}

    /**
     * @param \SkiaSharp\SKCanvas $canvas The canvas to remove.
     * @return void
     */
    public function RemoveCanvas($canvas) {}

    /**
     * Remove all canvases.
     * @return void
     */
    public function RemoveAll() {}

}
