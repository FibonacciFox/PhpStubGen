<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IEventAssignmentOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a binding of an event.  Current usage: (1) C# event assignment expression. (2) VB Add/Remove handler statement.
 */
interface IEventAssignmentOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $EventReference Reference to the event being bound.
     * @property \Microsoft\CodeAnalysis\IOperation $HandlerValue Handler supplied for the event.
     * @property bool $Adds True for adding a binding, false for removing one.
     */
}
