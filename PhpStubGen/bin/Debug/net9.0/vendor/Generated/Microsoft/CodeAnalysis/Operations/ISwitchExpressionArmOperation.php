<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ISwitchExpressionArmOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents one arm of a switch expression.
 */
interface ISwitchExpressionArmOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\IPatternOperation $Pattern The pattern to match.
     * @property \Microsoft\CodeAnalysis\IOperation $Guard Guard (when clause expression) associated with the switch arm, if any.
     * @property \Microsoft\CodeAnalysis\IOperation $Value Result value of the enclosing switch expression when this arm matches.
     */
}
