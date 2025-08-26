<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Symbols;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Symbols.OverrideHelper.ConversionCost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Conversion value used for overload resolution.
 */
class ConversionCost
{
    public const int Pass = 0;
    public const int PassCostly = 1;
    public const int ImplicitCast = 2;
    public const int LoosingPrecision = 4;
    public const int Warning = 8;
    public const int DefaultValue = 16;
    public const int TooManyArgs = 32;
    public const int MissingArgs = 64;
    public const int NoConversion = 128;
    public const int Error = 256;
}
