<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ISwitchOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a switch operation with a value to be switched upon and switch cases.  Current usage: (1) C# switch statement. (2) VB Select Case statement.
 */
interface ISwitchOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Value Value to be switched upon.
     * @property \Microsoft\CodeAnalysis\ILabelSymbol $ExitLabel Exit label for the switch statement.
     */
}
