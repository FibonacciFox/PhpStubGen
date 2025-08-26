<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IIsTypeOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an operation that tests if a value is of a specific type.  Current usage: (1) C# "is" operator expression. (2) VB "TypeOf" and "TypeOf IsNot" expression.
 */
interface IIsTypeOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $ValueOperand Value to test.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $TypeOperand Type for which to test.
     * @property bool $IsNegated Flag indicating if this is an "is not" type expression. True for VB "TypeOf ... IsNot ..." expression. False, otherwise.
     */
}
