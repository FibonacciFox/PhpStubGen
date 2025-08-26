<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ITypePatternOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a pattern comparing the input with a given type.  Current usage: (1) C# type pattern.
 */
interface ITypePatternOperation extends \Microsoft\CodeAnalysis\Operations\IPatternOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $MatchedType The type explicitly specified, or null if it was inferred (e.g. using var in C#).
     */
}
