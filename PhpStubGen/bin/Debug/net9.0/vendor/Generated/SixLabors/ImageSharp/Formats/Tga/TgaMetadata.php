<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Tga;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Tga.TgaMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides TGA specific metadata information for the image.
 */
class TgaMetadata implements \SixLabors\ImageSharp\IDeepCloneable
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Tga\TgaBitsPerPixel
     * Gets or sets the number of bits per pixel.
     */
    public $BitsPerPixel;

    /**
     * @var int
     * Gets or sets the the number of alpha bits per pixel.
     */
    public $AlphaChannelBits;

    /**
     * @return \SixLabors\ImageSharp\IDeepCloneable
     */
    public function DeepClone() {}

}
