<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IModuleSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a module within an assembly. Every assembly contains one or more modules.
 */
interface IModuleSymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\INamespaceSymbol $GlobalNamespace Returns a NamespaceSymbol representing the global (root) namespace, with module extent, that can be used to browse all of the symbols defined in this module.
     */
    /**
     * Given a namespace symbol, returns the corresponding module specific namespace symbol
     * @param \Microsoft\CodeAnalysis\INamespaceSymbol $namespaceSymbol
     * @return \Microsoft\CodeAnalysis\INamespaceSymbol
     */
    public function GetModuleNamespace($namespaceSymbol);

    /**
     * If this symbol represents a metadata module returns the underlying .  Otherwise, this returns .
     * @return \Microsoft\CodeAnalysis\ModuleMetadata
     */
    public function GetMetadata();

}
