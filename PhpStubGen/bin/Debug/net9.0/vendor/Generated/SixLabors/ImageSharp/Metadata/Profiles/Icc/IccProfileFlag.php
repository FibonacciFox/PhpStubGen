<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Metadata\Profiles\Icc;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Metadata.Profiles.Icc.IccProfileFlag
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Profile flags. Can be combined with a logical OR. The least-significant 16 bits are reserved for the ICC, the rest can be used for vendor specific values
 */
class IccProfileFlag
{
    public const int None = 0;
    public const int NotEmbedded = 0;
    public const int Independent = 0;
    public const int Embedded = 1;
    public const int NotIndependent = 2;
}
