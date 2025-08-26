<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.MetricConfiguration
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates the configuration for a metric and its respective data time series.
 */
class MetricConfiguration
{
    /**
     * @var int
     * Gets how many data time series a metric can contain as a maximum. Once this limit is reached, calls to TrackValue(..), TryGetDataSeries(..) and similar that would normally result in new series will return false.
     */
    public $SeriesCountLimit;

    /**
     * @var \Microsoft\ApplicationInsights\Metrics\IMetricSeriesConfiguration
     * Gets the configuration for how each series of this metric should be aggregated.
     */
    public $SeriesConfig;

    /**
     * @method bool Equals(\Microsoft\ApplicationInsights\Metrics\MetricConfiguration $other)
     */
    /**
     * Gets the maximum number of distinct values for a dimension identified by the specified 1-based dimension index.
     * @param int $dimensionNumber 1-based dimension number. Currently it can be 1...10.
     * @return int The maximum number of distinct values for the specified dimension.
     */
    public function GetValuesPerDimensionLimit($dimensionNumber) {}

    /**
     * Gets whether tho objects describe identical configuration.
     * @param \System\Object $obj A configuration object.
     * @return bool Whether tho objects describe identical configuration.
     */
    public function Equals($obj) {}

    /**
     * Gets the Hash Code for this object.
     * @return int The Hash Code for this object.
     */
    public function GetHashCode() {}

}
