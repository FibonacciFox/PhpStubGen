<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.ITelemetryInitializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an object that initializes  objects.
 */
interface ITelemetryInitializer
{
    /**
     * Initializes properties of the specified  object.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $telemetry
     * @return void
     */
    public function Initialize($telemetry);

}
