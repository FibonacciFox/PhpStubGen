<?php
declare(strict_types=1);

namespace System\CodeDom;

/**
 * Stub generated from .NET type System.CodeDom.MemberAttributes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines member attribute identifiers for class members.
 */
class MemberAttributes
{
    public const int Abstract = 1;
    public const int Final = 2;
    public const int Static = 3;
    public const int Override = 4;
    public const int Const = 5;
    public const int ScopeMask = 15;
    public const int New = 16;
    public const int VTableMask = 240;
    public const int Overloaded = 256;
    public const int Assembly = 4096;
    public const int FamilyAndAssembly = 8192;
    public const int Family = 12288;
    public const int FamilyOrAssembly = 16384;
    public const int Private = 20480;
    public const int Public = 24576;
    public const int AccessMask = 61440;
}
