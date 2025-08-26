<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Jpeg;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Jpeg.JpegDecoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Image decoder for generating an image out of a jpg stream.
 */
class JpegDecoder implements \SixLabors\ImageSharp\Formats\IImageDecoder, \SixLabors\ImageSharp\Formats\Jpeg\IJpegDecoderOptions, \SixLabors\ImageSharp\Formats\IImageInfoDetector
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
