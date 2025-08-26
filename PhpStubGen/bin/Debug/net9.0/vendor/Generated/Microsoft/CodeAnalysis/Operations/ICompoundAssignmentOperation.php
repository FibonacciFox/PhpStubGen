<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ICompoundAssignmentOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a compound assignment that mutates the target with the result of a binary operation.  Current usage: (1) C# compound assignment expression. (2) VB compound assignment expression.
 */
interface ICompoundAssignmentOperation extends \Microsoft\CodeAnalysis\Operations\IAssignmentOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\CommonConversion $InConversion Conversion applied to  before the operation occurs.
     * @property \Microsoft\CodeAnalysis\Operations\CommonConversion $OutConversion Conversion applied to the result of the binary operation, before it is assigned back to .
     * @property \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind $OperatorKind Kind of binary operation.
     * @property bool $IsLifted if this assignment contains a 'lifted' binary operation.
     * @property bool $IsChecked if overflow checking is performed for the arithmetic operation.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $OperatorMethod Operator method used by the operation, null if the operation does not use an operator method.
     */
}
