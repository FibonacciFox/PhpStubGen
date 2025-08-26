<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IMemberReferenceOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to a member of a class, struct, or interface.  Current usage: (1) C# member reference expression. (2) VB member reference expression.
 */
interface IMemberReferenceOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Instance Instance of the type. Null if the reference is to a static/shared member.
     * @property \Microsoft\CodeAnalysis\ISymbol $Member Referenced member.
     */
}
