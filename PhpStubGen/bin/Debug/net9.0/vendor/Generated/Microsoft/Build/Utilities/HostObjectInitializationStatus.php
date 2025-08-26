<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.HostObjectInitializationStatus
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The return value from InitializeHostObject.  This enumeration defines what action the ToolTask should take next, after we've tried to initialize the host object.
 */
class HostObjectInitializationStatus
{
    public const int UseHostObjectToExecute = 0;
    public const int UseAlternateToolToExecute = 1;
    public const int NoActionReturnSuccess = 2;
    public const int NoActionReturnFailure = 3;
}
