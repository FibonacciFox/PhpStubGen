<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Png;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Png.PngEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Image encoder for writing image data to a stream in png format.
 */
class PngEncoder implements \SixLabors\ImageSharp\Formats\IImageEncoder, \SixLabors\ImageSharp\Formats\Png\IPngEncoderOptions
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Png\PngCompressionLevel
     */
    public $CompressionLevel;

    /**
     * @var int
     */
    public $TextCompressionThreshold;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     */
    public $Quantizer;

    /**
     * @var int
     */
    public $Threshold;

    /**
     * @var bool
     */
    public $IgnoreMetadata;

    /**
     * @var \SixLabors\ImageSharp\Formats\Png\PngTransparentColorMode
     */
    public $TransparentColorMode;

    /**
     * @return \SixLabors\ImageSharp\Formats\Png\PngCompressionLevel
     */
    public function get_CompressionLevel() {}

    /**
     * @return int
     */
    public function get_TextCompressionThreshold() {}

    /**
     * @return \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     */
    public function get_Quantizer() {}

    /**
     * @return int
     */
    public function get_Threshold() {}

    /**
     * @return bool
     */
    public function get_IgnoreMetadata() {}

    /**
     * @return \SixLabors\ImageSharp\Formats\Png\PngTransparentColorMode
     */
    public function get_TransparentColorMode() {}

}
