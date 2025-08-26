<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SymbolEqualityComparer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows for the comparison of two  instances
 */
class SymbolEqualityComparer
{
    /**
     * Determines if two  instances are equal according to the rules of this comparer
     * @param \Microsoft\CodeAnalysis\ISymbol $x The first symbol to compare
     * @param \Microsoft\CodeAnalysis\ISymbol $y The second symbol to compare
     * @return bool True if the symbols are equivalent
     */
    public function Equals($x, $y) {}

    /**
     * @param \Microsoft\CodeAnalysis\ISymbol $obj
     * @return int
     */
    public function GetHashCode($obj) {}

}
