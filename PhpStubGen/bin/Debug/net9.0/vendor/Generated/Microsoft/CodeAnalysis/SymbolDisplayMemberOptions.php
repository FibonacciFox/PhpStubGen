<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolDisplayMemberOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the options for how members are displayed in the description of a symbol.
 */
class SymbolDisplayMemberOptions
{
    public const int None = 0;
    public const int IncludeType = 1;
    public const int IncludeModifiers = 2;
    public const int IncludeAccessibility = 4;
    public const int IncludeExplicitInterface = 8;
    public const int IncludeParameters = 16;
    public const int IncludeContainingType = 32;
    public const int IncludeConstantValue = 64;
    public const int IncludeRef = 128;
}
