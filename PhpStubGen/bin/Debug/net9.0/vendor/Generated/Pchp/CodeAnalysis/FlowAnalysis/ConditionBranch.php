<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.FlowAnalysis.ConditionBranch
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Whether the expression is evaluated as a part of branch condition. May have side effect of minimal evaluation (short-circuit evaluation) to current _state. Affects && and || operators, optionally other conditions that might infer more information to true or false branch.
 */
class ConditionBranch
{
    public const int AnyResult = 0;
    public const int Default = 0;
    public const int ToTrue = 1;
    public const int ToFalse = -1;
}
