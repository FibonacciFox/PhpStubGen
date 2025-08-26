<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.MetricSeriesConfigurationForMeasurement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * @ToDo: Complete documentation before stable release. {023}
 */
class MetricSeriesConfigurationForMeasurement implements \Microsoft\ApplicationInsights\Metrics\IMetricSeriesConfiguration
{
    /**
     * @var bool
     * Gets a value indicating whether @ToDo: Complete documentation before stable release. {612}
     */
    public $RequiresPersistentAggregation;

    /**
     * @var bool
     * Gets a value indicating whether @ToDo: Complete documentation before stable release. {691}
     */
    public $RestrictToUInt32Values;

    /**
     * @method bool Equals(\Microsoft\ApplicationInsights\Metrics\IMetricSeriesConfiguration $other)
     * @method bool Equals(\Microsoft\ApplicationInsights\Metrics\MetricSeriesConfigurationForMeasurement $other)
     */
    /**
     * @ToDo: Complete documentation before stable release. {287}
     * @param \Microsoft\ApplicationInsights\Metrics\MetricSeries $dataSeries @ToDo: Complete documentation before stable release. {864}
     * @param \Microsoft\ApplicationInsights\Metrics\Extensibility\MetricAggregationCycleKind $aggregationCycleKind @ToDo: Complete documentation before stable release. {203}
     * @return \Microsoft\ApplicationInsights\Metrics\Extensibility\IMetricSeriesAggregator @ToDo: Complete documentation before stable release. {983}
     */
    public function CreateNewAggregator($dataSeries, $aggregationCycleKind) {}

    /**
     * @ToDo: Complete documentation before stable release. {894}
     * @param \System\Object $obj @ToDo: Complete documentation before stable release. {102}
     * @return bool @ToDo: Complete documentation before stable release. {488}
     */
    public function Equals($obj) {}

    /**
     * @ToDo: Complete documentation before stable release. {869}
     * @return int @ToDo: Complete documentation before stable release. {755}
     */
    public function GetHashCode() {}

    /**
     * @return bool
     */
    public function get_RequiresPersistentAggregation() {}

}
