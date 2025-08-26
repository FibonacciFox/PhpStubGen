<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IMethodReferenceOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to a method other than as the target of an invocation.  Current usage: (1) C# method reference expression. (2) VB method reference expression.
 */
interface IMethodReferenceOperation extends \Microsoft\CodeAnalysis\Operations\IMemberReferenceOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $Method Referenced method.
     * @property bool $IsVirtual Indicates whether the reference uses virtual semantics.
     */
}
