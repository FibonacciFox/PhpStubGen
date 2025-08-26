<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.MetricManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * @ToDo: Complete documentation before stable release. {529}
 */
class MetricManager
{
    /**
     * @var \Microsoft\ApplicationInsights\Metrics\MetricsCollection
     * Gets @ToDo: Complete documentation before stable release. {328}
     */
    public $Metrics;

    /**
     * @ToDo: Complete documentation before stable release. {362}
     * @param string $metricNamespace @ToDo: Complete documentation before stable release. {953}
     * @param string $metricId @ToDo: Complete documentation before stable release. {176}
     * @param \Microsoft\ApplicationInsights\Metrics\IMetricSeriesConfiguration $config @ToDo: Complete documentation before stable release. {016}
     * @return \Microsoft\ApplicationInsights\Metrics\MetricSeries @ToDo: Complete documentation before stable release. {996}
     */
    public function CreateNewSeries($metricNamespace, $metricId, $config) {}

    /**
     * @ToDo: Complete documentation before stable release. {134}
     * @return void
     */
    public function Flush() {}

}
