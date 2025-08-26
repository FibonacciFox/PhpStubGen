<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolDisplayParameterOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies how parameters are displayed in the description of a (member, property/indexer, or delegate) symbol.
 */
class SymbolDisplayParameterOptions
{
    public const int None = 0;
    public const int IncludeExtensionThis = 1;
    public const int IncludeParamsRefOut = 2;
    public const int IncludeType = 4;
    public const int IncludeName = 8;
    public const int IncludeDefaultValue = 16;
    public const int IncludeOptionalBrackets = 32;
}
