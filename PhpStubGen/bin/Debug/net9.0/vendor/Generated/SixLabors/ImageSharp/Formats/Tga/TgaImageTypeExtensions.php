<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Tga;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Tga.TgaImageTypeExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods for TgaImageType enum.
 */
abstract class TgaImageTypeExtensions
{
    /**
     * Checks if this tga image type is run length encoded.
     * @param \SixLabors\ImageSharp\Formats\Tga\TgaImageType $imageType The tga image type.
     * @return bool True, if this image type is run length encoded, otherwise false.
     */
    public static function IsRunLengthEncoded($imageType) {}

    /**
     * Checks, if the image type has valid value.
     * @param \SixLabors\ImageSharp\Formats\Tga\TgaImageType $imageType The image type.
     * @return bool true, if its a valid tga image type.
     */
    public static function IsValid($imageType) {}

}
