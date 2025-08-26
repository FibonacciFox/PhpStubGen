<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.TelemetryDebugWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Writes telemetry items to debug output.
 */
class TelemetryDebugWriter implements \Microsoft\ApplicationInsights\Extensibility\IDebugOutput
{
    /**
     * @var bool
     * Gets or sets a value indicating whether writing telemetry items to debug output is enabled.
     */
    public static $IsTracingDisabled;

    /**
     * Write the specified  item to debug output.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $telemetry Item to write.
     * @param string $filteredBy If specified, indicates the telemetry item was filtered out and not sent to the API.
     * @return void
     */
    public static function WriteTelemetry($telemetry, $filteredBy = null) {}

    /**
     * Write the message to the VisualStudio output window.
     * @param string $message
     * @return void
     */
    public function WriteLine($message) {}

    /**
     * Checks to see if logging is enabled by an attached debugger.
     * @return bool true if a debugger is attached and logging is enabled; otherwise, false.
     */
    public function IsLogging() {}

    /**
     * Checks to see if debugger is attached.
     * @return bool true if debugger is attached.
     */
    public function IsAttached() {}

}
