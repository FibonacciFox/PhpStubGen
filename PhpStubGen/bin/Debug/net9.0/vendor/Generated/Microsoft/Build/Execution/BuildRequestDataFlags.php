<?php
declare(strict_types=1);

namespace Microsoft\Build\Execution;

/**
 * Stub generated from .NET type Microsoft.Build.Execution.BuildRequestDataFlags
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Flags providing additional control over the build request
 */
class BuildRequestDataFlags
{
    public const int None = 0;
    public const int ReplaceExistingProjectInstance = 1;
    public const int ProvideProjectStateAfterBuild = 2;
    public const int IgnoreExistingProjectState = 4;
    public const int ClearCachesAfterBuild = 8;
    public const int SkipNonexistentTargets = 16;
    public const int ProvideSubsetOfStateAfterBuild = 32;
    public const int IgnoreMissingEmptyAndInvalidImports = 64;
    public const int FailOnUnresolvedSdk = 128;
}
