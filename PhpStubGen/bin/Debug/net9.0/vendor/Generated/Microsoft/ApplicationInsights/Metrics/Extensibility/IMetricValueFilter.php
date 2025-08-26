<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.Extensibility.IMetricValueFilter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * @ToDo: Complete documentation before stable release. {265}
 */
interface IMetricValueFilter
{
    /**
     * @ToDo: Complete documentation before stable release. {919}
     * @param \Microsoft\ApplicationInsights\Metrics\MetricSeries $dataSeries @ToDo: Complete documentation before stable release. {526}
     * @param float $metricValue @ToDo: Complete documentation before stable release. {095}
     * @return bool @ToDo: Complete documentation before stable release. {464}
     */
    public function WillConsume($dataSeries, $metricValue);

    /**
     * @method bool WillConsume(\Microsoft\ApplicationInsights\Metrics\MetricSeries $dataSeries, \System\Object $metricValue)
     */
}
