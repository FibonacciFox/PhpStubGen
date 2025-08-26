<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework\Profiler;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.Profiler.EvaluationPass
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Evaluation main phases used by the profiler
 */
class EvaluationPass
{
    public const int TotalEvaluation = 0;
    public const int TotalGlobbing = 1;
    public const int InitialProperties = 2;
    public const int Properties = 3;
    public const int ItemDefinitionGroups = 4;
    public const int Items = 5;
    public const int LazyItems = 6;
    public const int UsingTasks = 7;
    public const int Targets = 8;
}
