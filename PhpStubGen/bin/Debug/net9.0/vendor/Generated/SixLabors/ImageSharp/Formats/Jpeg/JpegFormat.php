<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Jpeg;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Jpeg.JpegFormat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Registers the image encoders, decoders and mime type detectors for the jpeg format.
 */
class JpegFormat
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Jpeg\JpegFormat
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
     * @return \SixLabors\ImageSharp\Formats\Jpeg\JpegMetadata
     */
    public function CreateDefaultFormatMetadata() {}

}
