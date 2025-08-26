<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.IImageDecoder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates properties and methods required for decoding an image from a stream.
 */
interface IImageDecoder
{
    /**
     * Decodes the image from the specified stream to an .
     * @param \SixLabors\ImageSharp\Configuration $configuration The configuration for the image.
     * @param \System\IO\Stream $stream The  containing image data.
     * @return \SixLabors\ImageSharp\Image The .
     */
    public function Decode($configuration, $stream);

}
