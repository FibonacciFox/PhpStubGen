<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ICaseClauseOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a case clause.  Current usage: (1) C# case clause. (2) VB Case clause.
 */
interface ICaseClauseOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\CaseKind $CaseKind Kind of the clause.
     * @property \Microsoft\CodeAnalysis\ILabelSymbol $Label Label associated with the case clause, if any.
     */
}
