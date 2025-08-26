<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.ISymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a symbol (namespace, class, method, parameter, etc.) exposed by the compiler.
 */
interface ISymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\SymbolKind $Kind Gets the  indicating what kind of symbol it is.
     * @property string $Language Gets the source language ("C#" or "Visual Basic").
     * @property string $Name Gets the symbol name. Returns the empty string if unnamed.
     * @property string $MetadataName Gets the name of a symbol as it appears in metadata. Most of the time, this is the same as the Name property, with the following exceptions: The metadata name of generic types includes the "`1", "`2" etc. suffix that indicates the number of type parameters (it does not include, however, names of containing types or namespaces). The metadata name of explicit interface names have spaces removed, compared to the name property.The length of names is limited to not exceed metadata restrictions.
     * @property \Microsoft\CodeAnalysis\ISymbol $ContainingSymbol Gets the  for the immediately containing symbol.
     * @property \Microsoft\CodeAnalysis\IAssemblySymbol $ContainingAssembly Gets the  for the containing assembly. Returns null if the symbol is shared across multiple assemblies.
     * @property \Microsoft\CodeAnalysis\IModuleSymbol $ContainingModule Gets the  for the containing module. Returns null if the symbol is shared across multiple modules.
     * @property \Microsoft\CodeAnalysis\INamedTypeSymbol $ContainingType Gets the  for the containing type. Returns null if the symbol is not contained within a type.
     * @property \Microsoft\CodeAnalysis\INamespaceSymbol $ContainingNamespace Gets the  for the nearest enclosing namespace. Returns null if the symbol isn't contained in a namespace.
     * @property bool $IsDefinition Gets a value indicating whether the symbol is the original definition. Returns false if the symbol is derived from another symbol, by type substitution for instance.
     * @property bool $IsStatic Gets a value indicating whether the symbol is static.
     * @property bool $IsVirtual Gets a value indicating whether the symbol is virtual.
     * @property bool $IsOverride Gets a value indicating whether the symbol is an override of a base class symbol.
     * @property bool $IsAbstract Gets a value indicating whether the symbol is abstract.
     * @property bool $IsSealed Gets a value indicating whether the symbol is sealed.
     * @property bool $IsExtern Gets a value indicating whether the symbol is defined externally.
     * @property bool $IsImplicitlyDeclared Returns true if this symbol was automatically created by the compiler, and does not have an explicit corresponding source code declaration.
     * @property bool $CanBeReferencedByName Returns true if this symbol can be referenced by its name in code.
     * @property \Microsoft\CodeAnalysis\Accessibility $DeclaredAccessibility Gets a  indicating the declared accessibility for the symbol. Returns NotApplicable if no accessibility is declared.
     * @property \Microsoft\CodeAnalysis\ISymbol $OriginalDefinition Gets the  for the original definition of the symbol. If this symbol is derived from another symbol, by type substitution for instance, this gets the original symbol, as it was defined in source or metadata.
     * @property bool $HasUnsupportedMetadata Indicates that this symbol uses metadata that cannot be supported by the language.   Examples include: Pointer types in VBByRef return typeRequired custom modifiers This is distinguished from, for example, references to metadata symbols defined in assemblies that weren't referenced. Symbols where this returns true can never be used successfully, and thus should never appear in any IDE feature.  This is set for metadata symbols, as follows: Type - if a type is unsupported (for example, a pointer type)Method - parameter or return type is unsupportedField - type is unsupportedEvent - type is unsupportedProperty - type is unsupportedParameter - type is unsupported
     */
    /**
     * @param \Microsoft\CodeAnalysis\SymbolVisitor $visitor
     * @return void
     */
    public function Accept($visitor);

    /**
     * Returns the Documentation Comment ID for the symbol, or null if the symbol doesn't support documentation comments.
     * @return string
     */
    public function GetDocumentationCommentId();

    /**
     * Gets the XML (as text) for the comment associated with the symbol.
     * @param \System\Globalization\CultureInfo $preferredCulture Preferred culture or null for the default.
     * @param bool $expandIncludes Optionally, expand <include> elements.  No impact on non-source documentation comments.
     * @param \System\Threading\CancellationToken $cancellationToken Token allowing cancellation of request.
     * @return string The XML that would be written to the documentation file for the symbol.
     */
    public function GetDocumentationCommentXml($preferredCulture = null, $expandIncludes = null, $cancellationToken = null);

    /**
     * Converts the symbol to a string representation.
     * @param \Microsoft\CodeAnalysis\SymbolDisplayFormat $format Format or null for the default.
     * @return string A formatted string representation of the symbol.
     */
    public function ToDisplayString($format = null);

    /**
     * Convert a symbol to a string that can be displayed to the user. May be tailored to a specific location in the source code.
     * @param \Microsoft\CodeAnalysis\SemanticModel $semanticModel Binding information (for determining names appropriate to the context).
     * @param int $position A position in the source code (context).
     * @param \Microsoft\CodeAnalysis\SymbolDisplayFormat $format Formatting rules - null implies SymbolDisplayFormat.MinimallyQualifiedFormat.
     * @return string A formatted string that can be displayed to the user.
     */
    public function ToMinimalDisplayString($semanticModel, $position, $format = null);

    /**
     * Determines if this symbol is equal to another, according to the rules of the provided
     * @param \Microsoft\CodeAnalysis\ISymbol $other The other symbol to compare against
     * @param \Microsoft\CodeAnalysis\SymbolEqualityComparer $equalityComparer The  to use when comparing symbols
     * @return bool True if the symbols are equivalent.
     */
    public function Equals($other, $equalityComparer);

}
