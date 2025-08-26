<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IBinaryOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an operation with two operands and a binary operator that produces a result with a non-null type.  Current usage: (1) C# binary operator expression. (2) VB binary operator expression.
 */
interface IBinaryOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind $OperatorKind Kind of binary operation.
     * @property \Microsoft\CodeAnalysis\IOperation $LeftOperand Left operand.
     * @property \Microsoft\CodeAnalysis\IOperation $RightOperand Right operand.
     * @property bool $IsLifted if this is a 'lifted' binary operator.  When there is an operator that is defined to work on a value type, 'lifted' operators are created to work on the  versions of those value types.
     * @property bool $IsChecked if this is a 'checked' binary operator.
     * @property bool $IsCompareText if the comparison is text based for string or object comparison in VB.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $OperatorMethod Operator method used by the operation, null if the operation does not use an operator method.
     */
}
