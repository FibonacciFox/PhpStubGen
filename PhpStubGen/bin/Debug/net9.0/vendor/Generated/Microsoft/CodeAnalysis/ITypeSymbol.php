<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ITypeSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a type.
 */
interface ITypeSymbol extends \Microsoft\CodeAnalysis\INamespaceOrTypeSymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\TypeKind $TypeKind An enumerated value that identifies whether this type is an array, pointer, enum, and so on.
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $BaseType The declared base type of this type, or null. The object type, interface types, and pointer types do not have a base type. The base type of a type parameter is its effective base class.
     * @property bool $IsReferenceType True if this type is known to be a reference type. It is never the case that and  both return true. However, for an unconstrained type parameter,  and  will both return false.
     * @property bool $IsValueType True if this type is known to be a value type. It is never the case that and  both return true. However, for an unconstrained type parameter,  and  will both return false.
     * @property bool $IsAnonymousType Is this a symbol for an anonymous type (including anonymous VB delegate).
     * @property bool $IsTupleType Is this a symbol for a tuple .
     * @property bool $IsNativeIntegerType True if the type represents a native integer. In C#, the types represented by language keywords 'nint' and 'nuint'.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $OriginalDefinition The original definition of this symbol. If this symbol is constructed from another symbol by type substitution then  gets the original symbol as it was defined in source or metadata.
     * @property \Microsoft\CodeAnalysis\SpecialType $SpecialType An enumerated value that identifies certain 'special' types such as . Returns  if the type is not special.
     * @property bool $IsRefLikeType True if the type is ref-like, meaning it follows rules similar to CLR by-ref variables. False if the type is not ref-like or if the language has no concept of ref-like types.
     * @property bool $IsUnmanagedType True if the type is unmanaged according to language rules. False if managed or if the language has no concept of unmanaged types.
     * @property bool $IsReadOnly True if the type is readonly.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $NullableAnnotation Nullable annotation associated with the type, or  if there are none.
     */
    /**
     * Returns the corresponding symbol in this type or a base type that implements interfaceMember (either implicitly or explicitly), or null if no such symbol exists (which might be either because this type doesn't implement the container of interfaceMember, or this type doesn't supply a member that successfully implements interfaceMember).
     * @param \Microsoft\CodeAnalysis\ISymbol $interfaceMember Must be a non-null interface property, method, or event.
     * @return \Microsoft\CodeAnalysis\ISymbol
     */
    public function FindImplementationForInterfaceMember($interfaceMember);

    /**
     * Converts an ITypeSymbol and a nullable flow state to a string representation.
     * @param \Microsoft\CodeAnalysis\NullableFlowState $topLevelNullability The top-level nullability to use for formatting.
     * @param \Microsoft\CodeAnalysis\SymbolDisplayFormat $format Format or null for the default.
     * @return string A formatted string representation of the symbol with the given nullability.
     */
    public function ToDisplayString($topLevelNullability, $format = null);

    /**
     * Converts a symbol to a string that can be displayed to the user. May be tailored to a specific location in the source code.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel Binding information (for determining names appropriate to the context).
     * @param \Microsoft\CodeAnalysis\NullableFlowState $topLevelNullability The top-level nullability to use for formatting.
     * @param int $position A position in the source code (context).
     * @param \Microsoft\CodeAnalysis\SymbolDisplayFormat $format Formatting rules - null implies
     * @return string A formatted string that can be displayed to the user.
     */
    public function ToMinimalDisplayString($semanticModel, $topLevelNullability, $position, $format = null);

    /**
     * Returns the same type as this type but with the given nullable annotation.
     * @param \Microsoft\CodeAnalysis\NullableAnnotation $nullableAnnotation The nullable annotation to use
     * @return \Microsoft\CodeAnalysis\ITypeSymbol
     */
    public function WithNullableAnnotation($nullableAnnotation);

}
