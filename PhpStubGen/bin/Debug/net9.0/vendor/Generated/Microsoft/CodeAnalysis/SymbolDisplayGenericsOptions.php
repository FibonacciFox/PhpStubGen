<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolDisplayGenericsOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies the options for how generics are displayed in the description of a symbol.
 */
class SymbolDisplayGenericsOptions
{
    public const int None = 0;
    public const int IncludeTypeParameters = 1;
    public const int IncludeTypeConstraints = 2;
    public const int IncludeVariance = 4;
}
