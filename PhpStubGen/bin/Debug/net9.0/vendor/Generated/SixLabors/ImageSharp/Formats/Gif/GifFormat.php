<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Gif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Gif.GifFormat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Registers the image encoders, decoders and mime type detectors for the gif format.
 */
class GifFormat
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Gif\GifFormat
     * Gets the current instance.
     */
    public static $Instance;

    /**
     * @var string
     */
    public $Name;

    /**
     * @var string
     */
    public $DefaultMimeType;

    /**
     * @return \SixLabors\ImageSharp\Formats\Gif\GifMetadata
     */
    public function CreateDefaultFormatMetadata() {}

    /**
     * @return \SixLabors\ImageSharp\Formats\Gif\GifFrameMetadata
     */
    public function CreateDefaultFormatFrameMetadata() {}

}
