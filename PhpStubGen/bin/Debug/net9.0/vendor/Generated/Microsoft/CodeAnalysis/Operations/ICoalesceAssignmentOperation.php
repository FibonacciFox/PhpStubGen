<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ICoalesceAssignmentOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a coalesce assignment operation with a target and a conditionally-evaluated value: (1)  is evaluated for null. If it is null,  is evaluated and assigned to target. (2)  is conditionally evaluated if  is null, and the result is assigned into . The result of the entire expression is, which is only evaluated once.  Current usage: (1) C# null-coalescing assignment operation Target ??= Value.
 */
interface ICoalesceAssignmentOperation extends \Microsoft\CodeAnalysis\Operations\IAssignmentOperation
{
}
