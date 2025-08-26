<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Exif;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Exif.ExifParts
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies which parts will be written when the profile is added to an image.
 */
class ExifParts
{
    public const int None = 0;
    public const int IfdTags = 1;
    public const int ExifTags = 4;
    public const int GpsTags = 8;
    public const int All = 13;
}
