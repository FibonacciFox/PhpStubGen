<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IArrayTypeSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an array.
 */
interface IArrayTypeSymbol extends \Microsoft\CodeAnalysis\ITypeSymbol
{
    /**
     * @property int $Rank Gets the number of dimensions of this array. A regular single-dimensional array has rank 1, a two-dimensional array has rank 2, etc.
     * @property bool $IsSZArray Is this a zero-based one-dimensional array, i.e. SZArray in CLR terms. SZArray is an array type encoded in metadata with ELEMENT_TYPE_SZARRAY (always single-dim array with 0 lower bound). Non-SZArray type is encoded in metadata with ELEMENT_TYPE_ARRAY and with optional sizes and lower bounds. Even though non-SZArray can also be a single-dim array with 0 lower bound, the encoding of these types in metadata is distinct.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $ElementType Gets the type of the elements stored in the array.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $ElementNullableAnnotation Gets the top-level nullability of the elements stored in the array.
     */
    /**
     * @param \Microsoft\CodeAnalysis\IArrayTypeSymbol $other
     * @return bool
     */
    public function Equals($other);

}
