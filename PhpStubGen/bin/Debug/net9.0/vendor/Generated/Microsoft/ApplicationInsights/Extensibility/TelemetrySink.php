<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.TelemetrySink
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a destination for telemetry, consisting of a set of telemetry processors and a channel.
 */
class TelemetrySink implements \System\IDisposable, \Microsoft\ApplicationInsights\Extensibility\ITelemetryModule
{
    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\TelemetryProcessorChainBuilder
     * Gets or sets an instance of the  that this sink is using.
     */
    public $TelemetryProcessorChainBuilder;

    /**
     * @var \Microsoft\ApplicationInsights\Channel\ITelemetryChannel
     * Gets or sets the telemetry channel.
     */
    public $TelemetryChannel;

    /**
     * @var string
     * Gets or sets the name of the sink.
     */
    public $Name;

    /**
     * Releases resources used by the instance of  class.
     * @return void
     */
    public function Dispose() {}

    /**
     * Initializes the sink.
     * @param \Microsoft\ApplicationInsights\Extensibility\TelemetryConfiguration $configuration Telemetry configuration to be used during sink operation.
     * @return void
     */
    public function Initialize($configuration) {}

    /**
     * Processes a collected telemetry item.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $item Item to process.
     * @return void
     */
    public function Process($item) {}

}
