<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.ControlFlowBranchSemantics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Semantics associated with a .
 */
class ControlFlowBranchSemantics
{
    public const int None = 0;
    public const int Regular = 1;
    public const int Return = 2;
    public const int StructuredExceptionHandling = 3;
    public const int ProgramTermination = 4;
    public const int Throw = 5;
    public const int Rethrow = 6;
    public const int Error = 7;
}
