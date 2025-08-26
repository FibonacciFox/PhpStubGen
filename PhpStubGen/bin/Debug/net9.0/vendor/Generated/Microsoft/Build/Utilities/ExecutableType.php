<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.ExecutableType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Enumeration to express the type of executable being wrapped by Tracker.exe.
 */
class ExecutableType
{
    public const int Native32Bit = 0;
    public const int Native64Bit = 1;
    public const int ManagedIL = 2;
    public const int Managed32Bit = 3;
    public const int Managed64Bit = 4;
    public const int SameAsCurrentProcess = 5;
    public const int NativeARM64 = 6;
    public const int ManagedARM64 = 7;
}
