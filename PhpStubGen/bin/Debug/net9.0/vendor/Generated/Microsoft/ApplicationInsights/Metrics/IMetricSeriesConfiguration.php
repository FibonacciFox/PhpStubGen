<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.IMetricSeriesConfiguration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * @ToDo: Complete documentation before stable release. {510}
 */
interface IMetricSeriesConfiguration
{
    /**
     * @property bool $RequiresPersistentAggregation Gets a value indicating whether @ToDo: Complete documentation before stable release. {016}
     */
    /**
     * @ToDo: Complete documentation before stable release. {149}
     * @param \Microsoft\ApplicationInsights\Metrics\MetricSeries $dataSeries @ToDo: Complete documentation before stable release. {201}
     * @param \Microsoft\ApplicationInsights\Metrics\Extensibility\MetricAggregationCycleKind $aggregationCycleKind @ToDo: Complete documentation before stable release. {841}
     * @return \Microsoft\ApplicationInsights\Metrics\Extensibility\IMetricSeriesAggregator @ToDo: Complete documentation before stable release. {127}
     */
    public function CreateNewAggregator($dataSeries, $aggregationCycleKind);

}
