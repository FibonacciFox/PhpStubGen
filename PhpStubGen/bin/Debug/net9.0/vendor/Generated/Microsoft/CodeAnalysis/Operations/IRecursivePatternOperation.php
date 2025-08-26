<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IRecursivePatternOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a C# recursive pattern.
 */
interface IRecursivePatternOperation extends \Microsoft\CodeAnalysis\Operations\IPatternOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $MatchedType The type accepted for the recursive pattern.
     * @property \Microsoft\CodeAnalysis\ISymbol $DeconstructSymbol The symbol, if any, used for the fetching values for subpatterns. This is either a Deconstruct method, the type System.Runtime.CompilerServices.ITuple, or null (for example, in error cases or when matching a tuple type).
     * @property \Microsoft\CodeAnalysis\ISymbol $DeclaredSymbol Symbol declared by the pattern.
     */
}
