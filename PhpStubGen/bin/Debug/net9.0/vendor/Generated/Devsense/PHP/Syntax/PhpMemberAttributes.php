<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.PhpMemberAttributes
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PhpMemberAttributes
{
    public const int None = 0;
    public const int Public = 0;
    public const int Private = 1;
    public const int NamespacePrivate = 1;
    public const int Protected = 2;
    public const int VisibilityMask = 3;
    public const int ReadOnly = 4;
    public const int Static = 8;
    public const int AppStatic = 24;
    public const int StaticMask = 24;
    public const int Abstract = 32;
    public const int Final = 64;
    public const int Interface = 128;
    public const int Trait = 256;
    public const int Constructor = 512;
    public const int SpecialMembersMask = 512;
    public const int Enum = 1024;
    public const int TypeMask = 1408;
    public const int InactiveConditional = 2048;
    public const int PublicSet = 4096;
    public const int PrivateSet = 8192;
    public const int ProtectedSet = 16384;
    public const int SetVisibilityMask = 28672;
}
