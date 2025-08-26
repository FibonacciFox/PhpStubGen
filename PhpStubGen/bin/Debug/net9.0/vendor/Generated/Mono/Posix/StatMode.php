<?php
declare(strict_types=1);

namespace Mono\Posix;

/**
 * Stub generated from .NET type Mono.Posix.StatMode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class StatMode
{
    public const int OthersExecute = 1;
    public const int OthersWrite = 2;
    public const int OthersRead = 4;
    public const int GroupExecute = 8;
    public const int GroupWrite = 16;
    public const int GroupRead = 32;
    public const int OwnerExecute = 64;
    public const int OwnerWrite = 128;
    public const int OwnerRead = 256;
    public const int Sticky = 512;
    public const int SGid = 1024;
    public const int SUid = 2048;
    public const int FIFO = 4096;
    public const int CharDevice = 8192;
    public const int Directory = 16384;
    public const int BlockDevice = 24576;
    public const int Regular = 32768;
    public const int SymLink = 40960;
    public const int Socket = 49152;
}
