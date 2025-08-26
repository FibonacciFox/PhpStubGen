<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ISingleValueCaseClauseOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a case clause with a single value for comparison.  Current usage: (1) C# case clause of the form "case x" (2) VB case clause of the form "Case x".
 */
interface ISingleValueCaseClauseOperation extends \Microsoft\CodeAnalysis\Operations\ICaseClauseOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Value Case value.
     */
}
