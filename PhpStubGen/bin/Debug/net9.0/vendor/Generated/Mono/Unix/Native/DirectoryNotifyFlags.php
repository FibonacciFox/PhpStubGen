<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.DirectoryNotifyFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DirectoryNotifyFlags
{
    public const int DN_ACCESS = 1;
    public const int DN_MODIFY = 2;
    public const int DN_CREATE = 4;
    public const int DN_DELETE = 8;
    public const int DN_RENAME = 16;
    public const int DN_ATTRIB = 32;
    public const int DN_MULTISHOT = -2147483648;
}
