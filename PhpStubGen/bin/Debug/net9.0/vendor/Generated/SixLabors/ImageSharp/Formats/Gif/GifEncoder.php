<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Gif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Gif.GifEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Image encoder for writing image data to a stream in gif format.
 */
class GifEncoder implements \SixLabors\ImageSharp\Formats\IImageEncoder, \SixLabors\ImageSharp\Formats\Gif\IGifEncoderOptions
{
    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     * Gets or sets the quantizer for reducing the color count. Defaults to the
     */
    public $Quantizer;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Quantization\IPixelSamplingStrategy
     * Gets or sets the  used for quantization when building a global color table in case of .
     */
    public $GlobalPixelSamplingStrategy;

    /**
     * @return \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     */
    public function get_Quantizer() {}

    /**
     * @return \SixLabors\ImageSharp\Processing\Processors\Quantization\IPixelSamplingStrategy
     */
    public function get_GlobalPixelSamplingStrategy() {}

}
