<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Tga;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Tga.TgaDecoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Image decoder for Truevision TGA images.
 */
class TgaDecoder implements \SixLabors\ImageSharp\Formats\IImageDecoder, \SixLabors\ImageSharp\Formats\Tga\ITgaDecoderOptions, \SixLabors\ImageSharp\Formats\IImageInfoDetector
{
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

}
