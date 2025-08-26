<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Bmp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Bmp.IBmpEncoderOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Configuration options for use during bmp encoding.
 */
interface IBmpEncoderOptions
{
    /**
     * @property bool $SupportTransparency Gets a value indicating whether the encoder should support transparency. Note: Transparency support only works together with 32 bits per pixel. This option will change the default behavior of the encoder of writing a bitmap version 3 info header with no compression. Instead a bitmap version 4 info header will be written with the BITFIELDS compression.
     * @property \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer $Quantizer Gets the quantizer for reducing the color count for 8-Bit images.
     */
}
