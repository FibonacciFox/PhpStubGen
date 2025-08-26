<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Png;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Png.PngChunkFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides enumeration of available PNG optimization methods.
 */
class PngChunkFilter
{
    public const int None = 0;
    public const int ExcludePhysicalChunk = 1;
    public const int ExcludeGammaChunk = 2;
    public const int ExcludeExifChunk = 4;
    public const int ExcludeTextChunks = 8;
    public const int ExcludeAll = -1;
}
