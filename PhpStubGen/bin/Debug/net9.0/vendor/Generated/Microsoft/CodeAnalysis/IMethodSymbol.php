<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IMethodSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a method or method-like symbol (including constructor, destructor, operator, or property/event accessor).
 */
interface IMethodSymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\MethodKind $MethodKind Gets what kind of method this is. There are several different kinds of things in the C# language that are represented as methods. This property allow distinguishing those things without having to decode the name of the method.
     * @property int $Arity Returns the arity of this method, or the number of type parameters it takes. A non-generic method has zero arity.
     * @property bool $IsGenericMethod Returns whether this method is generic; i.e., does it have any type parameters?
     * @property bool $IsExtensionMethod Returns true if this method is an extension method.
     * @property bool $IsAsync Returns true if this method is an async method
     * @property bool $IsVararg Returns whether this method is using CLI VARARG calling convention. This is used for C-style variable argument lists. This is used extremely rarely in C# code and is represented using the undocumented "__arglist" keyword.  Note that methods with "params" on the last parameter are indicated with the "IsParams" property on ParameterSymbol, and are not represented with this property.
     * @property bool $IsCheckedBuiltin Returns whether this built-in operator checks for integer overflow.
     * @property bool $HidesBaseMethodsByName Returns true if this method hides base methods by name. This cannot be specified directly in the C# language, but can be true for methods defined in other languages imported from metadata. The equivalent of the "hidebyname" flag in metadata.
     * @property bool $ReturnsVoid Returns true if this method has no return type; i.e., returns "void".
     * @property bool $ReturnsByRef Returns true if this method returns by reference.
     * @property bool $ReturnsByRefReadonly Returns true if this method returns by ref readonly.
     * @property \Microsoft\CodeAnalysis\RefKind $RefKind Returns the RefKind of the method.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $ReturnType Gets the return type of the method.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $ReturnNullableAnnotation Gets the top-level nullability of the return type of the method.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $ConstructedFrom Returns the method symbol that this method was constructed from. The resulting method symbol has the same containing type (if any), but has type arguments that are the same as the type parameters (although its containing type might not).
     * @property bool $IsReadOnly Indicates whether the method is readonly, i.e. i.e. whether the 'this' receiver parameter is 'ref readonly'. Returns true for readonly instance methods and accessors and for reduced extension methods with a 'this in' parameter.
     * @property bool $IsInitOnly Returns true for 'init' set accessors, and false otherwise.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $OriginalDefinition Get the original definition of this symbol. If this symbol is derived from another symbol by (say) type substitution, this gets the original symbol, as it was defined in source or metadata.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $OverriddenMethod If this method overrides another method (because it both had the override modifier and there correctly was a method to override), returns the overridden method.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $ReceiverType If this method can be applied to an object, returns the type of object it is applied to.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $ReceiverNullableAnnotation If this method can be applied to an object, returns the top-level nullability of the object it is applied to.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $ReducedFrom If this method is a reduced extension method, returns the definition of extension method from which this was reduced. Otherwise, returns null.
     * @property \Microsoft\CodeAnalysis\ISymbol $AssociatedSymbol Returns a symbol (e.g. property, event, etc.) associated with the method.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $PartialDefinitionPart If this is a partial method implementation part, returns the corresponding definition part.  Otherwise null.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $PartialImplementationPart If this is a partial method declaration without a body, and the method is implemented with a body, returns that implementing definition.  Otherwise null.
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $AssociatedAnonymousDelegate If this method is a Lambda method (MethodKind = MethodKind.LambdaMethod) and there is an anonymous delegate associated with it, returns this delegate.  Returns null if the symbol is not a lambda or if it does not have an anonymous delegate associated with it.
     * @property bool $IsConditional Returns a flag indicating whether this symbol has at least one applied/inherited conditional attribute.
     */
    /**
     * If this method is a reduced extension method, returns a type inferred during reduction process for the type parameter.
     * @param \Microsoft\CodeAnalysis\ITypeParameterSymbol $reducedFromTypeParameter Type parameter of the corresponding  method.
     * @return \Microsoft\CodeAnalysis\ITypeSymbol Inferred type or Nothing if nothing was inferred.
     */
    public function GetTypeInferredDuringReduction($reducedFromTypeParameter);

    /**
     * If this is an extension method that can be applied to a receiver of the given type, returns a reduced extension method symbol thus formed. Otherwise, returns null.
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $receiverType
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function ReduceExtensionMethod($receiverType);

    /**
     * Returns a constructed method given its type arguments.
     * @param array $typeArguments The immediate type arguments to be replaced for type parameters in the method.
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function Construct($typeArguments);

    /**
     * Platform invoke information, or null if the method isn't a P/Invoke.
     * @return \Microsoft\CodeAnalysis\DllImportData
     */
    public function GetDllImportData();

}
