<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IRelationalPatternOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a pattern comparing the input with a constant value using a relational operator.  Current usage: (1) C# relational pattern.
 */
interface IRelationalPatternOperation extends \Microsoft\CodeAnalysis\Operations\IPatternOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind $OperatorKind The kind of the relational operator.
     * @property \Microsoft\CodeAnalysis\IOperation $Value Constant value of the pattern operation.
     */
}
