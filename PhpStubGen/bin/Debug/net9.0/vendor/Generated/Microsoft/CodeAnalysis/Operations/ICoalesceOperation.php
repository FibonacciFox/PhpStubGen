<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ICoalesceOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a coalesce operation with two operands: (1) , which is the first operand that is unconditionally evaluated and is the result of the operation if non null. (2) , which is the second operand that is conditionally evaluated and is the result of the operation if  is null.  Current usage: (1) C# null-coalescing expression "Value ?? WhenNull". (2) VB binary conditional expression "If(Value, WhenNull)".
 */
interface ICoalesceOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Value Operation to be unconditionally evaluated.
     * @property \Microsoft\CodeAnalysis\IOperation $WhenNull Operation to be conditionally evaluated if  evaluates to null/Nothing.
     * @property \Microsoft\CodeAnalysis\Operations\CommonConversion $ValueConversion Conversion associated with  when it is not null/Nothing. Identity if result type of the operation is the same as type of . Otherwise, if type of  is nullable, then conversion is applied to an unwrapped , otherwise to the  itself.
     */
}
