<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpListOption
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Flags that can control how a file listing is performed. If you are unsure what to use, set it to Auto.
 */
class FtpListOption
{
    public const int Auto = 0;
    public const int Modify = 1;
    public const int Size = 2;
    public const int SizeModify = 3;
    public const int AllFiles = 4;
    public const int ForceList = 8;
    public const int NameList = 16;
    public const int ForceNameList = 24;
    public const int DerefLinks = 32;
    public const int UseLS = 72;
    public const int Recursive = 128;
    public const int NoPath = 256;
    public const int IncludeSelfAndParent = 512;
    public const int UseStat = 1024;
}
