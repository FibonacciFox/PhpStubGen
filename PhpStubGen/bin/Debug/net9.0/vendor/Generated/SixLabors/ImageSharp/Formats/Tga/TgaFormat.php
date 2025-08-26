<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Tga;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Tga.TgaFormat
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Registers the image encoders, decoders and mime type detectors for the tga format.
 */
class TgaFormat
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Tga\TgaFormat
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
     * @return \SixLabors\ImageSharp\Formats\Tga\TgaMetadata
     */
    public function CreateDefaultFormatMetadata() {}

}
