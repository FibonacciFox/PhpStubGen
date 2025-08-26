<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.ILockedFramebuffer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ILockedFramebuffer extends \System\IDisposable
{
    /**
     * @property \System\IntPtr $Address Address of the first pixel
     * @property \Avalonia\PixelSize $Size Gets the framebuffer size in device pixels.
     * @property int $RowBytes Number of bytes per row
     * @property \Avalonia\Vector $Dpi DPI of underling screen
     * @property \Avalonia\Platform\PixelFormat $Format Pixel format
     */
}
