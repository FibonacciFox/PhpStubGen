<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.INamespaceOrTypeSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents either a namespace or a type.
 */
interface INamespaceOrTypeSymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property bool $IsNamespace Returns true if this symbol is a namespace. If it is not a namespace, it must be a type.
     * @property bool $IsType Returns true if this symbols is a type. If it is not a type, it must be a namespace.
     */
}
