<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Bmp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Bmp.BmpMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides Bmp specific metadata information for the image.
 */
class BmpMetadata implements \SixLabors\ImageSharp\IDeepCloneable
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Bmp\BmpInfoHeaderType
     * Gets or sets the bitmap info header type.
     */
    public $InfoHeaderType;

    /**
     * @var \SixLabors\ImageSharp\Formats\Bmp\BmpBitsPerPixel
     * Gets or sets the number of bits per pixel.
     */
    public $BitsPerPixel;

    /**
     * @return \SixLabors\ImageSharp\IDeepCloneable
     */
    public function DeepClone() {}

}
