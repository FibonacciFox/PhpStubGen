<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IForToLoopOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a for to loop with loop control variable and initial, limit and step values for the control variable.  Current usage: (1) VB 'For ... To ... Step' loop statement
 */
interface IForToLoopOperation extends \Microsoft\CodeAnalysis\Operations\ILoopOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $LoopControlVariable Refers to the operation for declaring a new local variable or reference an existing variable or an expression.
     * @property \Microsoft\CodeAnalysis\IOperation $InitialValue Operation for setting the initial value of the loop control variable. This comes from the expression between the 'For' and 'To' keywords.
     * @property \Microsoft\CodeAnalysis\IOperation $LimitValue Operation for the limit value of the loop control variable. This comes from the expression after the 'To' keyword.
     * @property \Microsoft\CodeAnalysis\IOperation $StepValue Operation for the step value of the loop control variable. This comes from the expression after the 'Step' keyword, or inferred by the compiler if 'Step' clause is omitted.
     * @property bool $IsChecked true if arithmetic operations behind this loop are 'checked'.
     */
}
