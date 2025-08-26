<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IUnaryOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an operation with one operand and a unary operator.  Current usage: (1) C# unary operation expression. (2) VB unary operation expression.
 */
interface IUnaryOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\UnaryOperatorKind $OperatorKind Kind of unary operation.
     * @property \Microsoft\CodeAnalysis\IOperation $Operand Operand.
     * @property bool $IsLifted if this is a 'lifted' unary operator.  When there is an operator that is defined to work on a value type, 'lifted' operators are created to work on the  versions of those value types.
     * @property bool $IsChecked if overflow checking is performed for the arithmetic operation.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $OperatorMethod Operator method used by the operation, null if the operation does not use an operator method.
     */
}
