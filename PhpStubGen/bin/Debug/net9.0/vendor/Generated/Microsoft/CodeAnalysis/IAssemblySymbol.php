<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IAssemblySymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a .NET assembly, consisting of one or more modules.
 */
interface IAssemblySymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property bool $IsInteractive True if the assembly contains interactive code.
     * @property \Microsoft\CodeAnalysis\AssemblyIdentity $Identity Gets the name of this assembly.
     * @property \Microsoft\CodeAnalysis\INamespaceSymbol $GlobalNamespace Gets the merged root namespace that contains all namespaces and types defined in the modules of this assembly. If there is just one module in this assembly, this property just returns the GlobalNamespace of that module.
     * @property bool $MightContainExtensionMethods Determines if the assembly might contain extension methods. If false, the assembly does not contain extension methods.
     */
    /**
     * Gets a value indicating whether this assembly gives access to internal symbols
     * @param \Microsoft\CodeAnalysis\IAssemblySymbol $toAssembly
     * @return bool
     */
    public function GivesAccessTo($toAssembly);

    /**
     * Lookup a type within the assembly using the canonical CLR metadata name of the type.
     * @param string $fullyQualifiedMetadataName Type name.
     * @return \Microsoft\CodeAnalysis\INamedTypeSymbol Symbol for the type or null if type cannot be found or is ambiguous.
     */
    public function GetTypeByMetadataName($fullyQualifiedMetadataName);

    /**
     * Returns the type symbol for a forwarded type based its canonical CLR metadata name. The name should refer to a non-nested type. If type with this name is not forwarded, null is returned.
     * @param string $fullyQualifiedMetadataName
     * @return \Microsoft\CodeAnalysis\INamedTypeSymbol
     */
    public function ResolveForwardedType($fullyQualifiedMetadataName);

    /**
     * If this symbol represents a metadata assembly returns the underlying .  Otherwise, this returns .
     * @return \Microsoft\CodeAnalysis\AssemblyMetadata
     */
    public function GetMetadata();

}
