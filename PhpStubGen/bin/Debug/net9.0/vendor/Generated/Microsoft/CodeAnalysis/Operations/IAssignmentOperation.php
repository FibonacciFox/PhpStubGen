<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IAssignmentOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a base interface for assignments.  Current usage: (1) C# simple, compound and deconstruction assignment expressions. (2) VB simple and compound assignment expressions.
 */
interface IAssignmentOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Target Target of the assignment.
     * @property \Microsoft\CodeAnalysis\IOperation $Value Value to be assigned to the target of the assignment.
     */
}
