<?php
declare(strict_types=1);

namespace Mono\Posix;

/**
 * Stub generated from .NET type Mono.Posix.FileMode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FileMode
{
    public const int S_IXOTH = 1;
    public const int S_IWOTH = 2;
    public const int S_IROTH = 4;
    public const int S_IXGRP = 8;
    public const int S_IWGRP = 16;
    public const int S_IRGRP = 32;
    public const int S_IXUSR = 64;
    public const int S_IWUSR = 128;
    public const int S_IRUSR = 256;
    public const int S_ISVTX = 512;
    public const int S_ISGID = 1024;
    public const int S_ISUID = 2048;
}
