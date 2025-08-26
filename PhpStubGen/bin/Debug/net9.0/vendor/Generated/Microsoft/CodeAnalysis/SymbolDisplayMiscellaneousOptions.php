<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolDisplayMiscellaneousOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies miscellaneous options about the format of symbol descriptions.
 */
class SymbolDisplayMiscellaneousOptions
{
    public const int None = 0;
    public const int UseSpecialTypes = 1;
    public const int EscapeKeywordIdentifiers = 2;
    public const int UseAsterisksInMultiDimensionalArrays = 4;
    public const int UseErrorTypeSymbolName = 8;
    public const int RemoveAttributeSuffix = 16;
    public const int ExpandNullable = 32;
    public const int IncludeNullableReferenceTypeModifier = 64;
    public const int AllowDefaultLiteral = 128;
    public const int IncludeNotNullableReferenceTypeModifier = 256;
}
