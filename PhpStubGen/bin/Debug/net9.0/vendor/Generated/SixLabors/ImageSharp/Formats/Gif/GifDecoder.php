<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Gif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Gif.GifDecoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Decoder for generating an image out of a gif encoded stream.
 */
class GifDecoder implements \SixLabors\ImageSharp\Formats\IImageDecoder, \SixLabors\ImageSharp\Formats\Gif\IGifDecoderOptions, \SixLabors\ImageSharp\Formats\IImageInfoDetector
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the metadata should be ignored when the image is being decoded.
     */
    public $IgnoreMetadata;

    /**
     * @var \SixLabors\ImageSharp\Metadata\FrameDecodingMode
     * Gets or sets the decoding mode for multi-frame images
     */
    public $DecodingMode;

    /**
     * @param \SixLabors\ImageSharp\Configuration $configuration
     * @param \System\IO\Stream $stream
     * @return \SixLabors\ImageSharp\Image
     */
    public function Decode($configuration, $stream) {}

    /**
     * @param \SixLabors\ImageSharp\Configuration $configuration
     * @param \System\IO\Stream $stream
     * @return \SixLabors\ImageSharp\IImageInfo
     */
    public function Identify($configuration, $stream) {}

    /**
     * @return bool
     */
    public function get_IgnoreMetadata() {}

    /**
     * @return \SixLabors\ImageSharp\Metadata\FrameDecodingMode
     */
    public function get_DecodingMode() {}

}
