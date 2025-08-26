<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.MetricDimensionNames.TelemetryContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains constants used to refer to metric dimensions that will be mapped to fields within the  attached to Application Insights metric telemetry item that represents  objects sent to the Application Insights cloud ingestion endpoint.When a metric has a dimension with this a name that equals to one of the constants defined here, the value of that dimension will not be sent as a regular dimension-value, but as the value of the corresponding field within the telemetry item's TelemetryContext. Note that this applies only to metrics that belong to Application Insights components and that are sent via the Application Insights ingestion endpoint. Metrics sent via other channels are not subject to this transformation.
 */
abstract class TelemetryContext
{
}
