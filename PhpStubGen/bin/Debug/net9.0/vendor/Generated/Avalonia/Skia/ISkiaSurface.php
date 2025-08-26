<?php
declare(strict_types=1);

namespace Avalonia\Skia;

/**
 * Stub generated from .NET type Avalonia.Skia.ISkiaSurface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ISkiaSurface extends \System\IDisposable
{
    /**
     * @property \SkiaSharp\SKSurface $Surface
     * @property bool $CanBlit
     */
    /**
     * @param \SkiaSharp\SKCanvas $canvas
     * @return void
     */
    public function Blit($canvas);

}
