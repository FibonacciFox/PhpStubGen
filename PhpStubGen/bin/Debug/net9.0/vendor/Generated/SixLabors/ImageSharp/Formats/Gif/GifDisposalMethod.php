<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Formats\Gif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Formats.Gif.GifDisposalMethod
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides enumeration for instructing the decoder what to do with the last image in an animation sequence. section 23
 */
class GifDisposalMethod
{
    public const int Unspecified = 0;
    public const int NotDispose = 1;
    public const int RestoreToBackground = 2;
    public const int RestoreToPrevious = 3;
}
