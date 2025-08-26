<?php
declare(strict_types=1);

namespace Avalonia\Media\Imaging;

/**
 * Stub generated from .NET type Avalonia.Media.Imaging.IPixelFormatReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPixelFormatReader
{
    /**
     * @return \Avalonia\Media\Imaging\Rgba8888Pixel
     */
    public function ReadNext();

    /**
     * @param \System\IntPtr $address
     * @return void
     */
    public function Reset($address);

}
