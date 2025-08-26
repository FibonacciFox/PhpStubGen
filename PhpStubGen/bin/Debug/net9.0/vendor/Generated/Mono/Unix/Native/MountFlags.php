<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.MountFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MountFlags
{
    public const int ST_RDONLY = 1;
    public const int ST_NOSUID = 2;
    public const int ST_NODEV = 4;
    public const int ST_NOEXEC = 8;
    public const int ST_SYNCHRONOUS = 16;
    public const int ST_REMOUNT = 32;
    public const int ST_MANDLOCK = 64;
    public const int ST_WRITE = 128;
    public const int ST_APPEND = 256;
    public const int ST_IMMUTABLE = 512;
    public const int ST_NOATIME = 1024;
    public const int ST_NODIRATIME = 2048;
    public const int ST_BIND = 4096;
}
