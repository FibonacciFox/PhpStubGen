<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IWhileLoopOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a while or do while loop.  Current usage: (1) C# 'while' and 'do while' loop statements. (2) VB 'While', 'Do While' and 'Do Until' loop statements.
 */
interface IWhileLoopOperation extends \Microsoft\CodeAnalysis\Operations\ILoopOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Condition Condition of the loop.
     * @property bool $ConditionIsTop True if the  is evaluated at start of each loop iteration. False if it is evaluated at the end of each loop iteration.
     * @property bool $ConditionIsUntil True if the loop has 'Until' loop semantics and the loop is executed while  is false.
     * @property \Microsoft\CodeAnalysis\IOperation $IgnoredCondition Additional conditional supplied for loop in error cases, which is ignored by the compiler. For example, for VB 'Do While' or 'Do Until' loop with syntax errors where both the top and bottom conditions are provided. The top condition is preferred and exposed as  and the bottom condition is ignored and exposed by this property. This property should be null for all non-error cases.
     */
}
