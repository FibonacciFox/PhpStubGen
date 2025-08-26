<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.FlowAnalysis.RoutineFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Flags describing special routine needs. Collected during flow analysis.
 */
class RoutineFlags
{
    public const int None = 0;
    public const int HasEval = 1;
    public const int HasInclude = 2;
    public const int HasIndirectVar = 4;
    public const int UsesLocals = 8;
    public const int UsesArgs = 16;
    public const int RequiresVarArg = 16;
    public const int IsGenerator = 32;
    public const int RequiresLocalsArray = 47;
    public const int UsesLateStatic = 64;
    public const int HasUserFunctionCall = 128;
    public const int IsUnreachable = 256;
    public const int MarkedDeclaredUnconditionally = 512;
    public const int IsReturnAnalysed = 1024;
}
