<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.StreamAccessOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Flags returned by  indicating additional information to the parsed and .
 */
class StreamAccessOptions
{
    public const int Empty = 0;
    public const int Read = 1;
    public const int Write = 2;
    public const int UseText = 4;
    public const int SeekEnd = 8;
    public const int Exclusive = 16;
    public const int FindFile = 32;
    public const int Temporary = 256;
    public const int Persistent = 2048;
    public const int Append = 4096;
    public const int Create = 8192;
    public const int Truncate = 16384;
    public const int ModeMask = 28688;
}
