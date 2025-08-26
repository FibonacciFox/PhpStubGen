<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IForEachLoopOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a for each loop.  Current usage: (1) C# 'foreach' loop statement (2) VB 'For Each' loop statement
 */
interface IForEachLoopOperation extends \Microsoft\CodeAnalysis\Operations\ILoopOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $LoopControlVariable Refers to the operation for declaring a new local variable or reference an existing variable or an expression.
     * @property \Microsoft\CodeAnalysis\IOperation $Collection Collection value over which the loop iterates.
     * @property bool $IsAsynchronous Whether this for each loop is asynchronous. Always false for VB.
     */
}
