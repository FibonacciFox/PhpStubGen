<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IIncrementOrDecrementOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an  or  operation. Note that this operation is different from an  as it mutates the , while unary operator expression does not mutate it's operand.  Current usage: (1) C# increment expression or decrement expression.
 */
interface IIncrementOrDecrementOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property bool $IsPostfix if this is a postfix expression.  if this is a prefix expression.
     * @property bool $IsLifted if this is a 'lifted' increment operator.  When there is an operator that is defined to work on a value type, 'lifted' operators are created to work on the  versions of those value types.
     * @property bool $IsChecked if overflow checking is performed for the arithmetic operation.
     * @property \Microsoft\CodeAnalysis\IOperation $Target Target of the assignment.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $OperatorMethod Operator method used by the operation, null if the operation does not use an operator method.
     */
}
