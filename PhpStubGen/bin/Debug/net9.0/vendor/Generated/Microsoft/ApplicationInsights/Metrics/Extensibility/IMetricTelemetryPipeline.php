<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.Extensibility.IMetricTelemetryPipeline
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an eventual destination for metric telemetry. For example, an Application Insights telemetry pipeline, a file or some other ingestion point.
 */
interface IMetricTelemetryPipeline
{
    /**
     * Send a metric aggregate to the eventual destination.
     * @param \Microsoft\ApplicationInsights\Metrics\MetricAggregate $metricAggregate The aggregate.
     * @param \System\Threading\CancellationToken $cancelToken Cancellation may or may not be supported by different destinations.
     * @return \System\Threading\Tasks\Task @ToDo: Complete documentation before stable release. {034}
     */
    public function TrackAsync($metricAggregate, $cancelToken);

    /**
     * @ToDo: Complete documentation before stable release. {453}
     * @param \System\Threading\CancellationToken $cancelToken @ToDo: Complete documentation before stable release. {697}
     * @return \System\Threading\Tasks\Task @ToDo: Complete documentation before stable release. {934}
     */
    public function FlushAsync($cancelToken);

}
