<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.ExceptionHandledAt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This enumeration is used by ExceptionTelemetry to identify if and where exception was handled.
 */
class ExceptionHandledAt
{
    public const int Unhandled = 0;
    public const int UserCode = 1;
    public const int Platform = 2;
}
