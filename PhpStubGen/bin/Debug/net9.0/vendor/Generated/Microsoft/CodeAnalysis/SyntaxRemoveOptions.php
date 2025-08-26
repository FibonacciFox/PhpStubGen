<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxRemoveOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SyntaxRemoveOptions
{
    public const int KeepNoTrivia = 0;
    public const int KeepLeadingTrivia = 1;
    public const int KeepTrailingTrivia = 2;
    public const int KeepExteriorTrivia = 3;
    public const int KeepUnbalancedDirectives = 4;
    public const int KeepDirectives = 8;
    public const int KeepEndOfLine = 16;
    public const int AddElasticMarker = 32;
}
