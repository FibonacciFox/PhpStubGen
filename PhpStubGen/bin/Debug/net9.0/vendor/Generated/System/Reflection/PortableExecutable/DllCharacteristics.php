<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.DllCharacteristics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DllCharacteristics
{
    public const int ProcessInit = 1;
    public const int ProcessTerm = 2;
    public const int ThreadInit = 4;
    public const int ThreadTerm = 8;
    public const int HighEntropyVirtualAddressSpace = 32;
    public const int DynamicBase = 64;
    public const int ForceIntegrity = 128;
    public const int NxCompatible = 256;
    public const int NoIsolation = 512;
    public const int NoSeh = 1024;
    public const int NoBind = 2048;
    public const int AppContainer = 4096;
    public const int WdmDriver = 8192;
    public const int ControlFlowGuard = 16384;
    public const int TerminalServerAware = 32768;
}
