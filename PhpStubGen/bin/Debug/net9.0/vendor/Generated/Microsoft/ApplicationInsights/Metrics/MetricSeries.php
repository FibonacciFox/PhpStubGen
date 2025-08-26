<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.MetricSeries
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a data time series of metric values. One or more MetricSeries are grouped into a single Metric. Use MetricSeries to track, aggregate and send values without the overhead of looking them up from the corresponding Metric object. Each Metric object contains a special zero-dimension series, plus, for multi-dimensional metrics, one series per unique dimension-values combination.
 */
class MetricSeries
{
    /**
     * @var \Microsoft\ApplicationInsights\Metrics\MetricIdentifier
     * Gets @ToDo: Complete documentation before stable release. {255}
     */
    public $MetricIdentifier;

    /**
     * @method void TrackValue(\System\Object $metricValue)
     */
    /**
     * Tracks the specified value. An aggregate representing tracked values will be automatically sent to the cloud ingestion endpoint at the end of each aggregation period.When non-default aggregation cycles are active, additional aggregates may be obtained by cycling respective aggregators. See @ToDo to learn more about this advanced use case.
     * @param float $metricValue The value to be aggregated.
     * @return void
     */
    public function TrackValue($metricValue) {}

}
