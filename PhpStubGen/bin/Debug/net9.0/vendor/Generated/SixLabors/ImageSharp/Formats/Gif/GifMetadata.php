<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Gif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Gif.GifMetadata
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides Gif specific metadata information for the image.
 */
class GifMetadata implements \SixLabors\ImageSharp\IDeepCloneable
{
    /**
     * @var int
     * Gets or sets the number of times any animation is repeated.  0 means to repeat indefinitely, count is set as repeat n-1 times. Defaults to 1.
     */
    public $RepeatCount;

    /**
     * @var \SixLabors\ImageSharp\Formats\Gif\GifColorTableMode
     * Gets or sets the color table mode.
     */
    public $ColorTableMode;

    /**
     * @var int
     * Gets or sets the length of the global color table if present.
     */
    public $GlobalColorTableLength;

    /**
     * @return \SixLabors\ImageSharp\IDeepCloneable
     */
    public function DeepClone() {}

}
