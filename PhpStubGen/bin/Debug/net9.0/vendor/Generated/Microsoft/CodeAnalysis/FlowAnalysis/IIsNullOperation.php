<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.IIsNullOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents result of checking whether the  is null. For reference types this checks if the  is a null reference, for nullable types this checks if the  doesn’t have a value. The node is produced as part of a flow graph during rewrite of and  nodes.
 */
interface IIsNullOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Operand Value to check.
     */
}
