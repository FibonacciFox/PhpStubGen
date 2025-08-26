<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPngEncoderFilterFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Various row filters to use when encoding a PNG.
 */
class SKPngEncoderFilterFlags
{
    public const int NoFilters = 0;
    public const int None = 8;
    public const int Sub = 16;
    public const int Up = 32;
    public const int Avg = 64;
    public const int Paeth = 128;
    public const int AllFilters = 248;
}
