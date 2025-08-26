<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.SeverityLevel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This enumeration is used by ExceptionTelemetry and TraceTelemetry to identify severity level.
 */
class SeverityLevel
{
    public const int Verbose = 0;
    public const int Information = 1;
    public const int Warning = 2;
    public const int Error = 3;
    public const int Critical = 4;
}
