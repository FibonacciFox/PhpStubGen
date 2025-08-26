<?php
declare(strict_types=1);

namespace System\Reflection\PortableExecutable;

/**
 * Stub generated from .NET type System.Reflection.PortableExecutable.SectionCharacteristics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SectionCharacteristics
{
    public const int TypeReg = 0;
    public const int TypeDSect = 1;
    public const int TypeNoLoad = 2;
    public const int TypeGroup = 4;
    public const int TypeNoPad = 8;
    public const int TypeCopy = 16;
    public const int ContainsCode = 32;
    public const int ContainsInitializedData = 64;
    public const int ContainsUninitializedData = 128;
    public const int LinkerOther = 256;
    public const int LinkerInfo = 512;
    public const int TypeOver = 1024;
    public const int LinkerRemove = 2048;
    public const int LinkerComdat = 4096;
    public const int MemProtected = 16384;
    public const int NoDeferSpecExc = 16384;
    public const int GPRel = 32768;
    public const int MemFardata = 32768;
    public const int MemSysheap = 65536;
    public const int MemPurgeable = 131072;
    public const int Mem16Bit = 131072;
    public const int MemLocked = 262144;
    public const int MemPreload = 524288;
    public const int Align1Bytes = 1048576;
    public const int Align2Bytes = 2097152;
    public const int Align4Bytes = 3145728;
    public const int Align8Bytes = 4194304;
    public const int Align16Bytes = 5242880;
    public const int Align32Bytes = 6291456;
    public const int Align64Bytes = 7340032;
    public const int Align128Bytes = 8388608;
    public const int Align256Bytes = 9437184;
    public const int Align512Bytes = 10485760;
    public const int Align1024Bytes = 11534336;
    public const int Align2048Bytes = 12582912;
    public const int Align4096Bytes = 13631488;
    public const int Align8192Bytes = 14680064;
    public const int AlignMask = 15728640;
    public const int LinkerNRelocOvfl = 16777216;
    public const int MemDiscardable = 33554432;
    public const int MemNotCached = 67108864;
    public const int MemNotPaged = 134217728;
    public const int MemShared = 268435456;
    public const int MemExecute = 536870912;
    public const int MemRead = 1073741824;
    public const int MemWrite = 2147483648;
}
