<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IRangeOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a range operation.  Current usage: (1) C# range expressions
 */
interface IRangeOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $LeftOperand Left operand.
     * @property \Microsoft\CodeAnalysis\IOperation $RightOperand Right operand.
     * @property bool $IsLifted true if this is a 'lifted' range operation.  When there is an operator that is defined to work on a value type, 'lifted' operators are created to work on the  versions of those value types.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $Method Factory method used to create this Range value. Can be null if appropriate symbol was not found.
     */
}
