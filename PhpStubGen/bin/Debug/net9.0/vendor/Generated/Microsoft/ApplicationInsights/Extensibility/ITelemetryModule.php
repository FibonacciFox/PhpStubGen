<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.ITelemetryModule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an object that supports initialization from .
 */
interface ITelemetryModule
{
    /**
     * Initialize method is called after all configuration properties have been loaded from the configuration.
     * @param \Microsoft\ApplicationInsights\Extensibility\TelemetryConfiguration $configuration
     * @return void
     */
    public function Initialize($configuration);

}
