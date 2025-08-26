<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.Characteristics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Characteristics
{
    public const int RelocsStripped = 1;
    public const int ExecutableImage = 2;
    public const int LineNumsStripped = 4;
    public const int LocalSymsStripped = 8;
    public const int AggressiveWSTrim = 16;
    public const int LargeAddressAware = 32;
    public const int BytesReversedLo = 128;
    public const int Bit32Machine = 256;
    public const int DebugStripped = 512;
    public const int RemovableRunFromSwap = 1024;
    public const int NetRunFromSwap = 2048;
    public const int System = 4096;
    public const int Dll = 8192;
    public const int UpSystemOnly = 16384;
    public const int BytesReversedHi = 32768;
}
