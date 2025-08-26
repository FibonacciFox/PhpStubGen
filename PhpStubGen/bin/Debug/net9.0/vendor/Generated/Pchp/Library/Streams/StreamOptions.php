<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.StreamOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Flags passed in the options argument to the  method.
 */
class StreamOptions
{
    public const int Empty = 0;
    public const int UseIncludePath = 1;
    public const int IgnoreUrl = 2;
    public const int EnforceSafeMode = 4;
    public const int ReportErrors = 8;
    public const int MustSeek = 16;
    public const int WillCast = 32;
    public const int LocateWrappersOnly = 64;
    public const int OpenForInclude = 128;
    public const int UseUrl = 256;
    public const int OnlyGetHeaders = 512;
    public const int DisableOpenBasedir = 1024;
    public const int Persistent = 2048;
}
