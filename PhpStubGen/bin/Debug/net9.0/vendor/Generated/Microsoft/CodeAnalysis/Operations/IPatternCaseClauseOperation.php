<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IPatternCaseClauseOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a case clause with a pattern and an optional guard operation.  Current usage: (1) C# pattern case clause.
 */
interface IPatternCaseClauseOperation extends \Microsoft\CodeAnalysis\Operations\ICaseClauseOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\ILabelSymbol $Label Label associated with the case clause. https://github.com/dotnet/roslyn/issues/27602: Similar property was added to the base interface, consider if we can remove this one.
     * @property \Microsoft\CodeAnalysis\Operations\IPatternOperation $Pattern Pattern associated with case clause.
     * @property \Microsoft\CodeAnalysis\IOperation $Guard Guard associated with the pattern case clause.
     */
}
