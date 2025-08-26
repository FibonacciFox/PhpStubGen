<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Compilation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The compilation object is an immutable representation of a single invocation of the compiler. Although immutable, a compilation is also on-demand, and will realize and cache data as necessary. A compilation can produce a new compilation from existing compilation with the application of small deltas. In many cases, it is more efficient than creating a new compilation from scratch, as the new compilation can reuse information from the old compilation.
 */
abstract class Compilation
{
    /**
     * @var bool
     * Returns true if this is a case sensitive compilation, false otherwise.  Case sensitivity affects compilation features such as name lookup as well as choosing what names to emit when there are multiple different choices (for example between a virtual method and an override).
     */
    public $IsCaseSensitive;

    /**
     * @var \Microsoft\CodeAnalysis\ScriptCompilationInfo
     */
    public $ScriptCompilationInfo;

    /**
     * @var string
     * Gets the source language ("C#" or "Visual Basic").
     */
    public $Language;

    /**
     * @var string
     * Simple assembly name, or null if not specified.
     */
    public $AssemblyName;

    /**
     * @var \Microsoft\CodeAnalysis\CompilationOptions
     * Gets the options the compilation was created with.
     */
    public $Options;

    /**
     * @var \Microsoft\CodeAnalysis\IAssemblySymbol
     * The  that represents the assembly being created.
     */
    public $Assembly;

    /**
     * @var \Microsoft\CodeAnalysis\IModuleSymbol
     * Gets the  for the module being created by compiling all of the source code.
     */
    public $SourceModule;

    /**
     * @var \Microsoft\CodeAnalysis\INamespaceSymbol
     * The root namespace that contains all namespaces and types defined in source code or in referenced metadata, merged into a single namespace hierarchy.
     */
    public $GlobalNamespace;

    /**
     * @var \Microsoft\CodeAnalysis\INamedTypeSymbol
     * The INamedTypeSymbol for the .NET System.Object type, which could have a TypeKind of Error if there was no COR Library in this Compilation.
     */
    public $ObjectType;

    /**
     * @var \Microsoft\CodeAnalysis\ITypeSymbol
     * The TypeSymbol for the type 'dynamic' in this Compilation.
     */
    public $DynamicType;

    /**
     * @var \Microsoft\CodeAnalysis\INamedTypeSymbol
     * A symbol representing the implicit Script class. This is null if the class is not defined in the compilation.
     */
    public $ScriptClass;

    /**
     * @method \Microsoft\CodeAnalysis\IArrayTypeSymbol CreateArrayTypeSymbol(\Microsoft\CodeAnalysis\ITypeSymbol $elementType, int $rank, \Microsoft\CodeAnalysis\NullableAnnotation $elementNullableAnnotation)
     */
    /**
     * Creates a new compilation equivalent to this one with different symbol instances.
     * @return \Microsoft\CodeAnalysis\Compilation
     */
    public function Clone() {}

    /**
     * Gets a new  for the specified syntax tree.
     * @param \Microsoft\CodeAnalysis\SyntaxTree $syntaxTree The specified syntax tree.
     * @param bool $ignoreAccessibility True if the SemanticModel should ignore accessibility rules when answering semantic questions.
     * @return \Microsoft\CodeAnalysis\SemanticModel
     */
    public function GetSemanticModel($syntaxTree, $ignoreAccessibility = null) {}

    /**
     * Returns a new INamedTypeSymbol representing an error type with the given name and arity in the given optional container.
     * @param \Microsoft\CodeAnalysis\INamespaceOrTypeSymbol $container
     * @param string $name
     * @param int $arity
     * @return \Microsoft\CodeAnalysis\INamedTypeSymbol
     */
    public function CreateErrorTypeSymbol($container, $name, $arity) {}

    /**
     * Returns a new INamespaceSymbol representing an error (missing) namespace with the given name.
     * @param \Microsoft\CodeAnalysis\INamespaceSymbol $container
     * @param string $name
     * @return \Microsoft\CodeAnalysis\INamespaceSymbol
     */
    public function CreateErrorNamespaceSymbol($container, $name) {}

    /**
     * Creates a compilation with the specified assembly name.
     * @param string $assemblyName The new assembly name.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function WithAssemblyName($assemblyName) {}

    /**
     * Creates a new compilation with the specified compilation options.
     * @param \Microsoft\CodeAnalysis\CompilationOptions $options The new options.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function WithOptions($options) {}

    /**
     * @param \Microsoft\CodeAnalysis\ScriptCompilationInfo $info
     * @return \Microsoft\CodeAnalysis\Compilation
     */
    public function WithScriptCompilationInfo($info) {}

    /**
     * Creates a new compilation with additional syntax trees.
     * @param array $trees The new syntax trees.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function AddSyntaxTrees($trees) {}

    /**
     * Creates a new compilation without the specified syntax trees. Preserves metadata info for use with trees added later.
     * @param array $trees The new syntax trees.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function RemoveSyntaxTrees($trees) {}

    /**
     * Creates a new compilation without any syntax trees. Preserves metadata info for use with trees added later.
     * @return \Microsoft\CodeAnalysis\Compilation
     */
    public function RemoveAllSyntaxTrees() {}

    /**
     * Creates a new compilation with an old syntax tree replaced with a new syntax tree. Reuses metadata from old compilation object.
     * @param \Microsoft\CodeAnalysis\SyntaxTree $oldTree The old tree.
     * @param \Microsoft\CodeAnalysis\SyntaxTree $newTree The new tree.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function ReplaceSyntaxTree($oldTree, $newTree) {}

    /**
     * Returns true if this compilation contains the specified tree. False otherwise.
     * @param \Microsoft\CodeAnalysis\SyntaxTree $syntaxTree A syntax tree.
     * @return bool
     */
    public function ContainsSyntaxTree($syntaxTree) {}

    /**
     * Creates a new compilation with the specified references.
     * @param array $newReferences The new references.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function WithReferences($newReferences) {}

    /**
     * Creates a new compilation with additional metadata references.
     * @param array $references The new references.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function AddReferences($references) {}

    /**
     * Creates a new compilation without the specified metadata references.
     * @param array $references The new references.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function RemoveReferences($references) {}

    /**
     * Creates a new compilation without any metadata references.
     * @return \Microsoft\CodeAnalysis\Compilation
     */
    public function RemoveAllReferences() {}

    /**
     * Creates a new compilation with an old metadata reference replaced with a new metadata reference.
     * @param \Microsoft\CodeAnalysis\MetadataReference $oldReference The old reference.
     * @param \Microsoft\CodeAnalysis\MetadataReference $newReference The new reference.
     * @return \Microsoft\CodeAnalysis\Compilation A new compilation.
     */
    public function ReplaceReference($oldReference, $newReference) {}

    /**
     * Gets the  or  for a metadata reference used to create this compilation.
     * @param \Microsoft\CodeAnalysis\MetadataReference $reference The target reference.
     * @return \Microsoft\CodeAnalysis\ISymbol Assembly or module symbol corresponding to the given reference or null if there is none.
     */
    public function GetAssemblyOrModuleSymbol($reference) {}

    /**
     * Gets the  that corresponds to the assembly symbol.
     * @param \Microsoft\CodeAnalysis\IAssemblySymbol $assemblySymbol The target symbol.
     * @return \Microsoft\CodeAnalysis\MetadataReference
     */
    public function GetMetadataReference($assemblySymbol) {}

    /**
     * Gets the corresponding compilation namespace for the specified module or assembly namespace.
     * @param \Microsoft\CodeAnalysis\INamespaceSymbol $namespaceSymbol
     * @return \Microsoft\CodeAnalysis\INamespaceSymbol
     */
    public function GetCompilationNamespace($namespaceSymbol) {}

    /**
     * Returns the Main method that will serves as the entry point of the assembly, if it is executable (and not a script).
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function GetEntryPoint($cancellationToken) {}

    /**
     * Get the symbol for the predefined type from the Cor Library referenced by this compilation.
     * @param \Microsoft\CodeAnalysis\SpecialType $specialType
     * @return \Microsoft\CodeAnalysis\INamedTypeSymbol
     */
    public function GetSpecialType($specialType) {}

    /**
     * Returns a new ArrayTypeSymbol representing an array type tied to the base types of the COR Library in this Compilation.
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $elementType
     * @param int $rank
     * @return \Microsoft\CodeAnalysis\IArrayTypeSymbol
     */
    public function CreateArrayTypeSymbol($elementType, $rank) {}

    /**
     * Returns a new IPointerTypeSymbol representing a pointer type tied to a type in this Compilation.
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $pointedAtType
     * @return \Microsoft\CodeAnalysis\IPointerTypeSymbol
     */
    public function CreatePointerTypeSymbol($pointedAtType) {}

    /**
     * Returns a new INamedTypeSymbol representing a native integer.
     * @param bool $signed
     * @return \Microsoft\CodeAnalysis\INamedTypeSymbol
     */
    public function CreateNativeIntegerTypeSymbol($signed) {}

    /**
     * Gets the type within the compilation's assembly and all referenced assemblies (other than those that can only be referenced via an extern alias) using its canonical CLR metadata name.
     * @param string $fullyQualifiedMetadataName
     * @return \Microsoft\CodeAnalysis\INamedTypeSymbol Null if the type can't be found.
     */
    public function GetTypeByMetadataName($fullyQualifiedMetadataName) {}

    /**
     * Classifies a conversion from  to  according to this compilation's programming language.
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $source Source type of value to be converted
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $destination Destination type of value to be converted
     * @return \Microsoft\CodeAnalysis\Operations\CommonConversion A  that classifies the conversion from the type to the  type.
     */
    public function ClassifyCommonConversion($source, $destination) {}

    /**
     * Returns true if there is an implicit (C#) or widening (VB) conversion from to . Returns false if either  or  is null, or if no such conversion exists.
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $fromType
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $toType
     * @return bool
     */
    public function HasImplicitConversion($fromType, $toType) {}

    /**
     * Checks if  is accessible from within . An optional qualifier of type is used to resolve protected access for instance members. All symbols are required to be from this compilation or some assembly referenced () by this compilation.  is required to be an  or .
     * @param \Microsoft\CodeAnalysis\ISymbol $symbol
     * @param \Microsoft\CodeAnalysis\ISymbol $within
     * @param \Microsoft\CodeAnalysis\ITypeSymbol $throughType
     * @return bool
     */
    public function IsSymbolAccessibleWithin($symbol, $within, $throughType = null) {}

    /**
     * Create a stream filled with default win32 resources.
     * @param bool $versionResource
     * @param bool $noManifest
     * @param \System\IO\Stream $manifestContents
     * @param \System\IO\Stream $iconInIcoFormat
     * @return \System\IO\Stream
     */
    public function CreateDefaultWin32Resources($versionResource, $noManifest, $manifestContents, $iconInIcoFormat) {}

    /**
     * Return true if there is a source declaration symbol name that matches the provided name. This may be faster than  when predicate is just a simple string check. is case sensitive or not depending on the target language.
     * @param string $name
     * @param \Microsoft\CodeAnalysis\SymbolFilter $filter
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return bool
     */
    public function ContainsSymbolsWithName($name, $filter = null, $cancellationToken = null) {}

    /**
     * Returns the required language version found in a , if any is found. Returns null if none is found.
     * @param \Microsoft\CodeAnalysis\Diagnostic $diagnostic
     * @return string
     */
    public static function GetRequiredLanguageVersion($diagnostic) {}

}
