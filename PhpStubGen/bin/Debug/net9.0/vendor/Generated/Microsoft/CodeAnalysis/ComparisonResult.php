<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.AssemblyIdentityComparer.ComparisonResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A set of possible outcomes of  comparison.
 */
class ComparisonResult
{
    public const int NotEquivalent = 0;
    public const int Equivalent = 1;
    public const int EquivalentIgnoringVersion = 2;
}
