<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IRelationalCaseClauseOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a case clause with custom relational operator for comparison.  Current usage: (1) VB relational case clause of the form "Case Is op x".
 */
interface IRelationalCaseClauseOperation extends \Microsoft\CodeAnalysis\Operations\ICaseClauseOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Value Case value.
     * @property \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind $Relation Relational operator used to compare the switch value with the case value.
     */
}
