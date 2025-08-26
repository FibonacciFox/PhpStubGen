<?php
declare(strict_types=1);

namespace Pchp\Library\Streams;

/**
 * Stub generated from .NET type Pchp.Library.Streams.FileModeFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * File attribute flags used in fileperms.
 */
class FileModeFlags
{
    public const int Execute = 73;
    public const int Write = 146;
    public const int Read = 292;
    public const int ReadWriteExecute = 511;
    public const int Pipe = 4096;
    public const int Character = 8192;
    public const int Directory = 16384;
    public const int File = 32768;
    public const int FileTypeMask = 61440;
    public const int Link = 1179648;
}
