<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.INamedTypeSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a type other than an array, a pointer, a type parameter.
 */
interface INamedTypeSymbol extends \Microsoft\CodeAnalysis\ITypeSymbol
{
    /**
     * @property int $Arity Returns the arity of this type, or the number of type parameters it takes. A non-generic type has zero arity.
     * @property bool $IsGenericType True if this type or some containing type has type parameters.
     * @property bool $IsUnboundGenericType True if this is a reference to an unbound generic type. A generic type is considered unbound if all of the type argument lists in its fully qualified name are empty. Note that the type arguments of an unbound generic type will be returned as error types because they do not really have type arguments.  An unbound generic type yields null for its BaseType and an empty result for its Interfaces.
     * @property bool $IsScriptClass Returns true if the type is a Script class. It might be an interactive submission class or a Script class in a csx file.
     * @property bool $IsImplicitClass Returns true if the type is the implicit class that holds onto invalid global members (like methods or statements in a non script file).
     * @property bool $IsComImport Specifies that the class or interface is imported from another module.  See and
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $OriginalDefinition Get the original definition of this type symbol. If this symbol is derived from another symbol by (say) type substitution, this gets the original symbol, as it was defined in source or metadata.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $DelegateInvokeMethod For delegate types, gets the delegate's invoke method.  Returns null on all other kinds of types.  Note that it is possible to have an ill-formed delegate type imported from metadata which does not have an Invoke method. Such a type will be classified as a delegate but its DelegateInvokeMethod would be null.
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $EnumUnderlyingType For enum types, gets the underlying type. Returns null on all other kinds of types.
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $ConstructedFrom Returns the type symbol that this type was constructed from. This type symbol has the same containing type (if any), but has type arguments that are the same as the type parameters (although its containing type might not).
     * @property \Microsoft\CodeAnalysis\ISymbol $AssociatedSymbol For implicitly declared delegate types returns the EventSymbol that caused this delegate type to be generated. For all other types returns null. Note, the set of possible associated symbols might be expanded in the future to reflect changes in the languages.
     * @property bool $MightContainExtensionMethods Determines if the symbol might contain extension methods. If false, the symbol does not contain extension methods.
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $TupleUnderlyingType If this is a tuple type with element names, returns the symbol for the tuple type without names. Otherwise, returns null. The type argument corresponding to the type of the extension field (VT[8].Rest), which is at the 8th (one based) position is always a symbol for another tuple, rather than its underlying type.
     * @property bool $IsSerializable True if the type is serializable (has Serializable metadata flag).
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $NativeIntegerUnderlyingType If this is a native integer, returns the symbol for the underlying type, either  or . Otherwise, returns null.
     */
    /**
     * Returns a constructed type given its type arguments.
     * @param array $typeArguments The immediate type arguments to be replaced for type parameters in the type.
     * @return \Microsoft\CodeAnalysis\INamedTypeSymbol
     */
    public function Construct($typeArguments);

    /**
     * Returns an unbound generic type of this named type.
     * @return \Microsoft\CodeAnalysis\INamedTypeSymbol
     */
    public function ConstructUnboundGenericType();

}
