<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.ITelemetryProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an object used to process telemetry as part of sending it to Application Insights.
 */
interface ITelemetryProcessor
{
    /**
     * Process a collected telemetry item.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $item A collected Telemetry item.
     * @return void
     */
    public function Process($item);

}
