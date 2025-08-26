<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Convert.NumberInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A result of number conversion algorithm.
 */
class NumberInfo
{
    public const int LongInteger = 2;
    public const int Double = 4;
    public const int Unconvertible = 16;
    public const int TypeMask = 22;
    public const int IsNumber = 64;
    public const int IsHexadecimal = 128;
    public const int IsPhpArray = 256;
    public const int IsString = 512;
}
