<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ITypeParameterSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a type parameter in a generic type or generic method.
 */
interface ITypeParameterSymbol extends \Microsoft\CodeAnalysis\ITypeSymbol
{
    /**
     * @property int $Ordinal The ordinal position of the type parameter in the parameter list which declares it. The first type parameter has ordinal zero.
     * @property \Microsoft\CodeAnalysis\VarianceKind $Variance The variance annotation, if any, of the type parameter declaration. Type parameters may be declared as covariant (out), contravariant (in), or neither.
     * @property \Microsoft\CodeAnalysis\TypeParameterKind $TypeParameterKind The type parameter kind of this type parameter.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $DeclaringMethod The method that declares the type parameter, or null.
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $DeclaringType The type that declares the type parameter, or null.
     * @property bool $HasReferenceTypeConstraint True if the reference type constraint (class) was specified for the type parameter.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $ReferenceTypeConstraintNullableAnnotation If  is true, returns the top-level nullability of the class constraint that was specified for the type parameter. If there was no class constraint, this returns .
     * @property bool $HasValueTypeConstraint True if the value type constraint (struct) was specified for the type parameter.
     * @property bool $HasUnmanagedTypeConstraint True if the value type constraint (unmanaged) was specified for the type parameter.
     * @property bool $HasNotNullConstraint True if the notnull constraint (notnull) was specified for the type parameter.
     * @property bool $HasConstructorConstraint True if the parameterless constructor constraint (new()) was specified for the type parameter.
     * @property \Microsoft\CodeAnalysis\ITypeParameterSymbol $OriginalDefinition Get the original definition of this type symbol. If this symbol is derived from another symbol by (say) type substitution, this gets the original symbol, as it was defined in source or metadata.
     * @property \Microsoft\CodeAnalysis\ITypeParameterSymbol $ReducedFrom If this is a type parameter of a reduced extension method, gets the type parameter definition that this type parameter was reduced from. Otherwise, returns Nothing.
     */
}
