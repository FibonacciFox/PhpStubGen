<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Indicate what kinds of declaration symbols will be included
 */
class SymbolFilter
{
    public const int None = 0;
    public const int Namespace = 1;
    public const int Type = 2;
    public const int Member = 4;
    public const int TypeAndMember = 6;
    public const int All = 7;
}
