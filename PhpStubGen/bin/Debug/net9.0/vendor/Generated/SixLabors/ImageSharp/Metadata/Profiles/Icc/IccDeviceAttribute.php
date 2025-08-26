<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Icc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Icc.IccDeviceAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Device attributes. Can be combined with a logical OR The least-significant 32 bits are defined by the ICC, the rest can be used for vendor specific values
 */
class IccDeviceAttribute
{
    public const int OpacityReflective = 0;
    public const int ReflectivityGlossy = 0;
    public const int PolarityPositive = 0;
    public const int ChromaColor = 0;
    public const int OpacityTransparent = 1;
    public const int ReflectivityMatte = 2;
    public const int PolarityNegative = 4;
    public const int ChromaBlackWhite = 8;
}
