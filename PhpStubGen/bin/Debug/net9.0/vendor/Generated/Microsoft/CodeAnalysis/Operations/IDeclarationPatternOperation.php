<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IDeclarationPatternOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a pattern that declares a symbol.  Current usage: (1) C# declaration pattern.
 */
interface IDeclarationPatternOperation extends \Microsoft\CodeAnalysis\Operations\IPatternOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $MatchedType The type explicitly specified, or null if it was inferred (e.g. using var in C#).
     * @property bool $MatchesNull True if the pattern is of a form that accepts null. For example, in C# the pattern `var x` will match a null input, while the pattern `string x` will not.
     * @property \Microsoft\CodeAnalysis\ISymbol $DeclaredSymbol Symbol declared by the pattern, if any.
     */
}
