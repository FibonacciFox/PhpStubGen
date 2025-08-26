<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Png;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Png.PngFormat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Registers the image encoders, decoders and mime type detectors for the png format.
 */
class PngFormat
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Png\PngFormat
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
     * @return \SixLabors\ImageSharp\Formats\Png\PngMetadata
     */
    public function CreateDefaultFormatMetadata() {}

}
