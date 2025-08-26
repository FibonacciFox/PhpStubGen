<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.SequencePropertyInitializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An  that populates  property for the Microsoft internal telemetry sent to the Vortex endpoint.
 */
class SequencePropertyInitializer implements \Microsoft\ApplicationInsights\Extensibility\ITelemetryInitializer
{
    /**
     * Populates  with unique ID and sequential number.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $telemetry
     * @return void
     */
    public function Initialize($telemetry) {}

}
