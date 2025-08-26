<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.PhpStreams.StreamLockOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Value used as an argument to flock() calls. Passed to streams using the with option set to .
 */
class StreamLockOptions
{
    public const int Shared = 1;
    public const int Exclusive = 2;
    public const int Unlock = 3;
    public const int NoBlocking = 4;
}
