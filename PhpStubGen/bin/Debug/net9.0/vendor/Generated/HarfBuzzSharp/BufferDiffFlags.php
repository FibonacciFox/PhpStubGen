<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.BufferDiffFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BufferDiffFlags
{
    public const int Equal = 0;
    public const int ContentTypeMismatch = 1;
    public const int LengthMismatch = 2;
    public const int NotdefPresent = 4;
    public const int DottedCirclePresent = 8;
    public const int CodepointMismatch = 16;
    public const int ClusterMismatch = 32;
    public const int GlyphFlagsMismatch = 64;
    public const int PositionMismatch = 128;
}
