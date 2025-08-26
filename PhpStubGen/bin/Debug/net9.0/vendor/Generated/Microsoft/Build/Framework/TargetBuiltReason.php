<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TargetBuiltReason
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The reason that a target was built by its parent target.
 */
class TargetBuiltReason
{
    public const int None = 0;
    public const int BeforeTargets = 1;
    public const int DependsOn = 2;
    public const int AfterTargets = 3;
    public const int InitialTargets = 4;
    public const int DefaultTargets = 5;
    public const int EntryTargets = 6;
}
