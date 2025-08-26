<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Bmp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Bmp.BmpEncoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Image encoder for writing an image to a stream as a Windows bitmap.
 */
class BmpEncoder implements \SixLabors\ImageSharp\Formats\IImageEncoder, \SixLabors\ImageSharp\Formats\Bmp\IBmpEncoderOptions
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the encoder should support transparency. Note: Transparency support only works together with 32 bits per pixel. This option will change the default behavior of the encoder of writing a bitmap version 3 info header with no compression. Instead a bitmap version 4 info header will be written with the BITFIELDS compression.
     */
    public $SupportTransparency;

    /**
     * @var \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     * Gets or sets the quantizer for reducing the color count for 8-Bit images. Defaults to OctreeQuantizer.
     */
    public $Quantizer;

    /**
     * @return bool
     */
    public function get_SupportTransparency() {}

    /**
     * @return \SixLabors\ImageSharp\Processing\Processors\Quantization\IQuantizer
     */
    public function get_Quantizer() {}

}
