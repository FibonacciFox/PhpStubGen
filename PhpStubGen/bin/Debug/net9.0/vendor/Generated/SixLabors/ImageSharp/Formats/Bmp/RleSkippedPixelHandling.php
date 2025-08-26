<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Bmp;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Bmp.RleSkippedPixelHandling
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines possible options, how skipped pixels during decoding of run length encoded bitmaps should be treated.
 */
class RleSkippedPixelHandling
{
    public const int Black = 0;
    public const int Transparent = 1;
    public const int FirstColorOfPalette = 2;
}
