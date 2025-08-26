<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Png;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Png.PngDecoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Decoder for generating an image out of a png encoded stream.
 */
class PngDecoder implements \SixLabors\ImageSharp\Formats\IImageDecoder, \SixLabors\ImageSharp\Formats\Png\IPngDecoderOptions, \SixLabors\ImageSharp\Formats\IImageInfoDetector
{
    /**
     * @var bool
     */
    public $IgnoreMetadata;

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

}
