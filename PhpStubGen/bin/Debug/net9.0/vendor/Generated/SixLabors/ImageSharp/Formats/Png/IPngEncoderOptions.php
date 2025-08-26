<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Png;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Png.IPngEncoderOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The options available for manipulating the encoder pipeline.
 */
interface IPngEncoderOptions
{
    /**
     * @property \SixLabors\ImageSharp\Formats\Png\PngCompressionLevel $CompressionLevel Gets the compression level 1-9. Defaults to .
     * @property int $TextCompressionThreshold Gets the threshold of characters in text metadata, when compression should be used.
     * @property \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer $Quantizer Gets the quantizer for reducing the color count.
     * @property int $Threshold Gets the transparency threshold.
     * @property bool $IgnoreMetadata Gets a value indicating whether the metadata should be ignored when the image is being encoded. When set to true, all ancillary chunks will be skipped.
     * @property \SixLabors\ImageSharp\Formats\Png\PngTransparentColorMode $TransparentColorMode Gets a value indicating whether fully transparent pixels that may contain R, G, B values which are not 0, should be converted to transparent black, which can yield in better compression in some cases.
     */
}
