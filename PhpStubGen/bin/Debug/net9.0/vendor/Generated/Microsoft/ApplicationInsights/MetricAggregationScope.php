<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.MetricAggregationScope
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used when getting or creating a  to optionally specify the scope across which the values for the metric are to be aggregated in memory. Intended for advanced scenarios. The default "" is used whenever MetricAggregationScope is not specified explicitly.
 */
class MetricAggregationScope
{
    public const int TelemetryConfiguration = 0;
    public const int TelemetryClient = 1;
}
