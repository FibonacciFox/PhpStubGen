<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.IImageInfoDetector
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates methods used for detecting the raw image information without fully decoding it.
 */
interface IImageInfoDetector
{
    /**
     * Reads the raw image information from the specified stream.
     * @param \SixLabors\ImageSharp\Configuration $configuration The configuration for the image.
     * @param \System\IO\Stream $stream The  containing image data.
     * @return \SixLabors\ImageSharp\IImageInfo The  object
     */
    public function Identify($configuration, $stream);

}
