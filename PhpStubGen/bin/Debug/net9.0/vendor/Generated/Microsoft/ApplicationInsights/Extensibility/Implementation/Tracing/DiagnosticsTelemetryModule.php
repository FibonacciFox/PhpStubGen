<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation\Tracing;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.Tracing.DiagnosticsTelemetryModule
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Use diagnostics telemetry module to report SDK internal problems to the portal and VS debug output window.
 */
class DiagnosticsTelemetryModule implements \Microsoft\ApplicationInsights\Extensibility\ITelemetryModule, \Microsoft\ApplicationInsights\Extensibility\Implementation\Tracing\IHeartbeatPropertyManager, \System\IDisposable
{
    /**
     * @var bool
     * Gets or sets a value indicating whether or not the Heartbeat feature is disabled.
     */
    public $IsHeartbeatEnabled;

    /**
     * @var \System\TimeSpan
     * Gets or sets the delay interval between heartbeats.   Note that there is a minimum interval  and if an attempt to make the interval less than this minimum value is detected, the interval rate will be set to the minimum. Also note, if the interval is set to any value less than the current channel flush rate, the heartbeat may not be emitted at expected times. (The heartbeat will still be sent, but after having been cached for a time first).
     */
    public $HeartbeatInterval;

    /**
     * @var string
     * Gets or sets diagnostics Telemetry Module LogLevel configuration setting. Possible values LogAlways, Critical, Error, Warning, Informational and Verbose.
     */
    public $Severity;

    /**
     * @var string
     * Gets or sets instrumentation key for diagnostics. Use to redirect SDK internal problems reporting to the separate instrumentation key.
     */
    public $DiagnosticsInstrumentationKey;

    /**
     * Initializes this telemetry module.
     * @param \Microsoft\ApplicationInsights\Extensibility\TelemetryConfiguration $configuration Telemetry configuration to use for this telemetry module.
     * @return void
     */
    public function Initialize($configuration) {}

    /**
     * Add a new Heartbeat property to the payload sent with each heartbeat.  To update the value of the property you are adding to the heartbeat, .  Note that you cannot add a HeartbeatProperty with a name that already exists in the Heartbeat payload, including (but not limited to) the name of SDK-default items.
     * @param string $propertyName Name of the heartbeat value to add
     * @param string $propertyValue Current value of the heartbeat value to add
     * @param bool $isHealthy Flag indicating whether or not the property represents a healthy value
     * @return bool True if the new payload item is successfully added, false otherwise.
     */
    public function AddHeartbeatProperty($propertyName, $propertyValue, $isHealthy) {}

    /**
     * Disposes this object.
     * @return void
     */
    public function Dispose() {}

    /**
     * @return bool
     */
    public function get_IsHeartbeatEnabled() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_IsHeartbeatEnabled($value) {}

    /**
     * @return \System\TimeSpan
     */
    public function get_HeartbeatInterval() {}

    /**
     * @param \System\TimeSpan $value
     * @return void
     */
    public function set_HeartbeatInterval($value) {}

}
