<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IDynamicMemberReferenceOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to a member of a class, struct, or module that is dynamically bound.  Current usage: (1) C# dynamic member reference expression. (2) VB late bound member reference expression.
 */
interface IDynamicMemberReferenceOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Instance Instance receiver. In VB, this can be null.
     * @property string $MemberName Referenced member.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $ContainingType The containing type of the referenced member, if different from type of the .
     */
}
