<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IRangeCaseClauseOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a case clause with range of values for comparison.  Current usage: (1) VB range case clause of the form "Case x To y".
 */
interface IRangeCaseClauseOperation extends \Microsoft\CodeAnalysis\Operations\ICaseClauseOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $MinimumValue Minimum value of the case range.
     * @property \Microsoft\CodeAnalysis\IOperation $MaximumValue Maximum value of the case range.
     */
}
