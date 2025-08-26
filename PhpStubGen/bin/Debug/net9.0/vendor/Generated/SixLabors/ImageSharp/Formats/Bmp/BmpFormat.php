<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Bmp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Bmp.BmpFormat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Registers the image encoders, decoders and mime type detectors for the bmp format.
 */
class BmpFormat
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Bmp\BmpFormat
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
     * @return \SixLabors\ImageSharp\Formats\Bmp\BmpMetadata
     */
    public function CreateDefaultFormatMetadata() {}

}
