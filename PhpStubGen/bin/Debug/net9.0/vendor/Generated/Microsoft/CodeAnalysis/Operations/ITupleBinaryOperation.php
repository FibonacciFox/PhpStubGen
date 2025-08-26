<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ITupleBinaryOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a comparison of two operands that returns a bool type.  Current usage: (1) C# tuple binary operator expression.
 */
interface ITupleBinaryOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind $OperatorKind Kind of binary operation.
     * @property \Microsoft\CodeAnalysis\IOperation $LeftOperand Left operand.
     * @property \Microsoft\CodeAnalysis\IOperation $RightOperand Right operand.
     */
}
