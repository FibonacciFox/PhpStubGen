<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.INamespaceSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a namespace.
 */
interface INamespaceSymbol extends \Microsoft\CodeAnalysis\INamespaceOrTypeSymbol
{
    /**
     * @property bool $IsGlobalNamespace Returns whether this namespace is the unnamed, global namespace that is at the root of all namespaces.
     * @property \Microsoft\CodeAnalysis\NamespaceKind $NamespaceKind The kind of namespace: Module, Assembly or Compilation. Module namespaces contain only members from the containing module that share the same namespace name. Assembly namespaces contain members for all modules in the containing assembly that share the same namespace name. Compilation namespaces contain all members, from source or referenced metadata (assemblies and modules) that share the same namespace name.
     * @property \Microsoft\CodeAnalysis\Compilation $ContainingCompilation The containing compilation for compilation namespaces.
     */
}
