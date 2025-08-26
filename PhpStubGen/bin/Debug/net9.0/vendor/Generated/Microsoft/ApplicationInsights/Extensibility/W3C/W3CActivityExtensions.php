<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\W3C;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.W3C.W3CActivityExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extends Activity to support W3C distributed tracing standard.
 */
abstract class W3CActivityExtensions
{
    /**
     * Generate new W3C context.
     * @param \System\Diagnostics\Activity $activity Activity to generate W3C context on.
     * @return \System\Diagnostics\Activity The same Activity for chaining.
     */
    public static function GenerateW3CContext($activity) {}

    /**
     * Checks if current Activity has W3C properties on it.
     * @param \System\Diagnostics\Activity $activity Activity to check.
     * @return bool True if Activity has W3C properties, false otherwise.
     */
    public static function IsW3CActivity($activity) {}

    /**
     * Updates context on the Activity based on the W3C Context in the parent Activity tree.
     * @param \System\Diagnostics\Activity $activity Activity to update W3C context on.
     * @return \System\Diagnostics\Activity The same Activity for chaining.
     */
    public static function UpdateContextOnActivity($activity) {}

    /**
     * Gets traceparent header value for the Activity or null if there is no W3C context on it.
     * @param \System\Diagnostics\Activity $activity Activity to read W3C context from.
     * @return string traceparent header value.
     */
    public static function GetTraceparent($activity) {}

    /**
     * Initializes W3C context on the Activity from traceparent header value.
     * @param \System\Diagnostics\Activity $activity Activity to set W3C context on.
     * @param string $value Valid traceparent header like 00-0af7651916cd43dd8448eb211c80319c-b9c7c989f97918e1-01.
     * @return void
     */
    public static function SetTraceparent($activity, $value) {}

    /**
     * Gets tracestate header value from the Activity.
     * @param \System\Diagnostics\Activity $activity Activity to get tracestate from.
     * @return string tracestate header value.
     */
    public static function GetTracestate($activity) {}

    /**
     * Sets tracestate header value on the Activity.
     * @param \System\Diagnostics\Activity $activity Activity to set tracestate on.
     * @param string $value tracestate header value.
     * @return void
     */
    public static function SetTracestate($activity, $value) {}

    /**
     * Gets TraceId from the Activity. Use carefully: if may cause iteration over all tags!
     * @param \System\Diagnostics\Activity $activity Activity to get traceId from.
     * @return string TraceId value or null if it does not exist.
     */
    public static function GetTraceId($activity) {}

    /**
     * Gets SpanId from the Activity. Use carefully: if may cause iteration over all tags!
     * @param \System\Diagnostics\Activity $activity Activity to get spanId from.
     * @return string SpanId value or null if it does not exist.
     */
    public static function GetSpanId($activity) {}

    /**
     * Gets ParentSpanId from the Activity. Use carefully: if may cause iteration over all tags!
     * @param \System\Diagnostics\Activity $activity Activity to get ParentSpanId from.
     * @return string ParentSpanId value or null if it does not exist.
     */
    public static function GetParentSpanId($activity) {}

    /**
     * Sets Activity W3C context on the telemetry.
     * @param \System\Diagnostics\Activity $activity Activity to update telemetry from.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $telemetry Telemetry item.
     * @param bool $forceUpdate Force update if properties are already set.
     * @return void
     */
    public static function UpdateTelemetry($activity, $telemetry, $forceUpdate) {}

}
