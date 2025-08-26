<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.TelemetryConfiguration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates the global telemetry configuration typically loaded from the ApplicationInsights.config file.
 */
class TelemetryConfiguration implements \System\IDisposable
{
    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\TelemetryConfiguration
     * Gets the active  instance loaded from the ApplicationInsights.config file. If the configuration file does not exist, the active configuration instance is initialized with minimum defaults needed to send telemetry to Application Insights.
     */
    public static $Active;

    /**
     * @var string
     * Gets or sets the default instrumentation key for the application.
     */
    public $InstrumentationKey;

    /**
     * @var bool
     * Gets or sets a value indicating whether sending of telemetry to Application Insights is disabled.
     */
    public $DisableTelemetry;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\TelemetryProcessorChainBuilder
     * Gets the TelemetryProcessorChainBuilder which can build and populate TelemetryProcessors in the TelemetryConfiguration.
     */
    public $TelemetryProcessorChainBuilder;

    /**
     * @var \Microsoft\ApplicationInsights\Channel\ITelemetryChannel
     * Gets or sets the telemetry channel for the default sink.
     */
    public $TelemetryChannel;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\IApplicationIdProvider
     * Gets or sets the Application Id Provider.
     */
    public $ApplicationIdProvider;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\TelemetrySink
     * Gets the default telemetry sink.
     */
    public $DefaultTelemetrySink;

    /**
     * Creates a new  instance loaded from the ApplicationInsights.config file. If the configuration file does not exist, the new configuration instance is initialized with minimum defaults needed to send telemetry to Application Insights.
     * @return \Microsoft\ApplicationInsights\Extensibility\TelemetryConfiguration
     */
    public static function CreateDefault() {}

    /**
     * Creates a new  instance loaded from the specified configuration.
     * @param string $config An xml serialized configuration.
     * @return \Microsoft\ApplicationInsights\Extensibility\TelemetryConfiguration
     */
    public static function CreateFromConfiguration($config) {}

    /**
     * Releases resources used by the current instance of the  class.
     * @return void
     */
    public function Dispose() {}

}
