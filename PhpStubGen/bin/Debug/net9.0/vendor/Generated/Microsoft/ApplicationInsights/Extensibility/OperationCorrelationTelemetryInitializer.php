<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.OperationCorrelationTelemetryInitializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Telemetry initializer that populates OperationContext for the telemetry item based on context stored in an AsyncLocal variable.
 */
class OperationCorrelationTelemetryInitializer implements \Microsoft\ApplicationInsights\Extensibility\ITelemetryInitializer
{
    /**
     * Initializes/Adds operation id to the existing telemetry item.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $telemetryItem Target telemetry item to add operation id.
     * @return void
     */
    public function Initialize($telemetryItem) {}

}
