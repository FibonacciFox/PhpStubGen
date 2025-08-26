<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IConditionalOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a conditional operation with: (1)  to be tested, (2)  operation to be executed when  is true and (3)  operation to be executed when the  is false.  Current usage: (1) C# ternary expression "a ? b : c" and if statement. (2) VB ternary expression "If(a, b, c)" and If Else statement.
 */
interface IConditionalOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Condition Condition to be tested.
     * @property \Microsoft\CodeAnalysis\IOperation $WhenTrue Operation to be executed if the  is true.
     * @property \Microsoft\CodeAnalysis\IOperation $WhenFalse Operation to be executed if the  is false.
     * @property bool $IsRef Is result a managed reference
     */
}
