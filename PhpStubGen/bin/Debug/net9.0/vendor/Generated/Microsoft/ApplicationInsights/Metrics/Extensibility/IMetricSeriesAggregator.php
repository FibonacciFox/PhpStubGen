<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.Extensibility.IMetricSeriesAggregator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * @ToDo: Complete documentation before stable release. {558}
 */
interface IMetricSeriesAggregator
{
    /**
     * @property \Microsoft\ApplicationInsights\Metrics\MetricSeries $DataSeries Gets @ToDo: Complete documentation before stable release. {969}
     */
    /**
     * @ToDo: Complete documentation before stable release. {792}
     * @return bool @ToDo: Complete documentation before stable release. {235}
     */
    public function TryRecycle();

    /**
     * @ToDo: Complete documentation before stable release. {734}
     * @param \System\DateTimeOffset $periodStart @ToDo: Complete documentation before stable release. {299}
     * @return void
     */
    public function Reset($periodStart);

    /**
     * @ToDo: Complete documentation before stable release. {099}
     * @param \System\DateTimeOffset $periodEnd @ToDo: Complete documentation before stable release. {193}
     * @return \Microsoft\ApplicationInsights\Metrics\MetricAggregate @ToDo: Complete documentation before stable release. {573}
     */
    public function CompleteAggregation($periodEnd);

    /**
     * @ToDo: Complete documentation before stable release. {221}
     * @param \System\DateTimeOffset $periodEnd @ToDo: Complete documentation before stable release. {203}
     * @return \Microsoft\ApplicationInsights\Metrics\MetricAggregate @ToDo: Complete documentation before stable release. {615}
     */
    public function CreateAggregateUnsafe($periodEnd);

    /**
     * @ToDo: Complete documentation before stable release. {574}
     * @param float $metricValue @ToDo: Complete documentation before stable release. {887}
     * @return void
     */
    public function TrackValue($metricValue);

    /**
     * @method void Reset(\System\DateTimeOffset $periodStart, \Microsoft\ApplicationInsights\Metrics\Extensibility\IMetricValueFilter $valueFilter)
     * @method void TrackValue(\System\Object $metricValue)
     */
}
