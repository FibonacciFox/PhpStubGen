<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IPointerTypeSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a pointer type such as "int *". Pointer types are used only in unsafe code.
 */
interface IPointerTypeSymbol extends \Microsoft\CodeAnalysis\ITypeSymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $PointedAtType Gets the type of the storage location that an instance of the pointer type points to.
     */
}
