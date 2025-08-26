<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKSwizzle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Various utility methods for when swizzling pixels.
 */
abstract class SKSwizzle
{
    /**
     * @method void SwapRedBlue(\System\IntPtr $dest, \System\IntPtr $src, int $count)
     */
    /**
     * Swizzles the byte order of 32-bit pixels, swapping R and B. (RGBA <-> BGRA)
     * @param \System\IntPtr $pixels The pixel buffer to swizzle.
     * @param int $count The size of the pixel buffers.
     * @return void
     */
    public static function SwapRedBlue($pixels, $count) {}

}
