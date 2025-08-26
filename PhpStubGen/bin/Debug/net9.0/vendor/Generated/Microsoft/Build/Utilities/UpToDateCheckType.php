<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.UpToDateCheckType
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The possible types of up to date check that we can support
 */
class UpToDateCheckType
{
    public const int InputNewerThanOutput = 0;
    public const int InputOrOutputNewerThanTracking = 1;
    public const int InputNewerThanTracking = 2;
}
