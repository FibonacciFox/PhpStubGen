<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.MetricSeriesConfigurationForMeasurement.AggregateKindConstants
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Groups constants used by metric aggregates produced by aggregators that are configured by metric configurations represented through instances of . This class cannot be instantiated. To access the constants, use the extension method MetricConfigurations.Common.Measurement().Constants() or .
 */
class AggregateKindConstants
{
    /**
     * @var string
     * Gets the kind moniker for aggregates produced by aggregators that are configured by metric configurations represented through instances of .
     */
    public $AggregateKindMoniker;

    /**
     * @var \Microsoft\ApplicationInsights\Metrics\MetricSeriesConfigurationForMeasurement\AggregateKindConstants\DataKeysConstants
     * Gets constants used to refer to data fields contained within aggregates produced by aggregators that are configured by metric configurations represented through instances of .
     */
    public $AggregateKindDataKeys;

}
