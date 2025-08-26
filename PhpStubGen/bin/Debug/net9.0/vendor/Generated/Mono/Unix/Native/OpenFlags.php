<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.OpenFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class OpenFlags
{
    public const int O_RDONLY = 0;
    public const int O_WRONLY = 1;
    public const int O_RDWR = 2;
    public const int O_CREAT = 64;
    public const int O_EXCL = 128;
    public const int O_NOCTTY = 256;
    public const int O_TRUNC = 512;
    public const int O_APPEND = 1024;
    public const int O_NONBLOCK = 2048;
    public const int O_SYNC = 4096;
    public const int O_ASYNC = 8192;
    public const int O_DIRECT = 16384;
    public const int O_LARGEFILE = 32768;
    public const int O_DIRECTORY = 65536;
    public const int O_NOFOLLOW = 131072;
    public const int O_NOATIME = 262144;
    public const int O_CLOEXEC = 524288;
    public const int O_PATH = 2097152;
}
