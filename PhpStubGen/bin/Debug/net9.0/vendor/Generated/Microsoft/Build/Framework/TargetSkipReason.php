<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TargetSkipReason
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A reason why a target was skipped.
 */
class TargetSkipReason
{
    public const int None = 0;
    public const int PreviouslyBuiltSuccessfully = 1;
    public const int PreviouslyBuiltUnsuccessfully = 2;
    public const int OutputsUpToDate = 3;
    public const int ConditionWasFalse = 4;
}
