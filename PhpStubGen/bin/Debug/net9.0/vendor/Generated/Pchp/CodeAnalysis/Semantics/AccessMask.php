<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.AccessMask
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AccessMask
{
    public const int None = 0;
    public const int Read = 1;
    public const int Write = 2;
    public const int ReadRef = 5;
    public const int WriteRef = 10;
    public const int ReadQuiet = 16;
    public const int EnsureObject = 33;
    public const int EnsureArray = 65;
    public const int ReadMask = 117;
    public const int Unset = 128;
    public const int WriteMask = 138;
    public const int Isset = 273;
    public const int IsNotRef = 512;
}
