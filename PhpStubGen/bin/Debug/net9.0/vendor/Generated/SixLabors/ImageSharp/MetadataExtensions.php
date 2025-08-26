<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.MetadataExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for the  type.
 */
abstract class MetadataExtensions
{
    /**
     * @method \SixLabors\ImageSharp\Formats\Gif\GifFrameMetadata GetGifMetadata(\SixLabors\ImageSharp\Metadata\ImageFrameMetadata $metadata)
     */
    /**
     * Gets the bmp format specific metadata for the image.
     * @param \SixLabors\ImageSharp\Metadata\ImageMetadata $metadata The metadata this method extends.
     * @return \SixLabors\ImageSharp\Formats\Bmp\BmpMetadata The .
     */
    public static function GetBmpMetadata($metadata) {}

    /**
     * Gets the gif format specific metadata for the image.
     * @param \SixLabors\ImageSharp\Metadata\ImageMetadata $metadata The metadata this method extends.
     * @return \SixLabors\ImageSharp\Formats\Gif\GifMetadata The .
     */
    public static function GetGifMetadata($metadata) {}

    /**
     * Gets the jpeg format specific metadata for the image.
     * @param \SixLabors\ImageSharp\Metadata\ImageMetadata $metadata The metadata this method extends.
     * @return \SixLabors\ImageSharp\Formats\Jpeg\JpegMetadata The .
     */
    public static function GetJpegMetadata($metadata) {}

    /**
     * Gets the png format specific metadata for the image.
     * @param \SixLabors\ImageSharp\Metadata\ImageMetadata $metadata The metadata this method extends.
     * @return \SixLabors\ImageSharp\Formats\Png\PngMetadata The .
     */
    public static function GetPngMetadata($metadata) {}

    /**
     * Gets the tga format specific metadata for the image.
     * @param \SixLabors\ImageSharp\Metadata\ImageMetadata $metadata The metadata this method extends.
     * @return \SixLabors\ImageSharp\Formats\Tga\TgaMetadata The .
     */
    public static function GetTgaMetadata($metadata) {}

}
