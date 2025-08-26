<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\PixelFormats;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.PixelFormats.PixelConversionModifiers
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Flags responsible to select additional operations which could be efficiently applied in  or  knowing the pixel type.
 */
class PixelConversionModifiers
{
    public const int None = 0;
    public const int Scale = 1;
    public const int Premultiply = 2;
    public const int SRgbCompand = 4;
}
