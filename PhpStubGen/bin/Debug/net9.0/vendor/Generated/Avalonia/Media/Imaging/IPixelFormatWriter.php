<?php
declare(strict_types=1);

namespace Avalonia\Media\Imaging;

/**
 * Stub generated from .NET type Avalonia.Media.Imaging.IPixelFormatWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPixelFormatWriter
{
    /**
     * @param \Avalonia\Media\Imaging\Rgba8888Pixel $pixel
     * @return void
     */
    public function WriteNext($pixel);

    /**
     * @param \System\IntPtr $address
     * @return void
     */
    public function Reset($address);

}
