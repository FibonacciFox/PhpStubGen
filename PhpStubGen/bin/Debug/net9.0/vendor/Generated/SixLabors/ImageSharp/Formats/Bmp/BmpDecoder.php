<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Bmp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Bmp.BmpDecoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Image decoder for generating an image out of a Windows bitmap stream.
 */
class BmpDecoder implements \SixLabors\ImageSharp\Formats\IImageDecoder, \SixLabors\ImageSharp\Formats\Bmp\IBmpDecoderOptions, \SixLabors\ImageSharp\Formats\IImageInfoDetector
{
    /**
     * @var \SixLabors\ImageSharp\Formats\Bmp\RleSkippedPixelHandling
     * Gets or sets a value indicating how to deal with skipped pixels, which can occur during decoding run length encoded bitmaps.
     */
    public $RleSkippedPixelHandling;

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
     * @return \SixLabors\ImageSharp\Formats\Bmp\RleSkippedPixelHandling
     */
    public function get_RleSkippedPixelHandling() {}

}
