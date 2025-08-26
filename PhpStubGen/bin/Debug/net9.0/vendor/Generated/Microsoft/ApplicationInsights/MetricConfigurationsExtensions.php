<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.MetricConfigurationsExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides the default Metric Configuration for Measurements. Do not use directly. Instead, use: MetricConfigurations.Common.Xxxx().
 */
abstract class MetricConfigurationsExtensions
{
    /**
     * Use to measure properties and/or counts of items. Also, use to measure attributes and/or rates of events. Produces aggregates that contain simple statistics about tracked values per time period: Count, Sum, Min, Max. (This is the most commonly used metric configuration and is the default unless otherwise specified.)For example, use this metric configuration to measure: Size and number of server requests per time period; Duration and rate of database calls per time period; Number of sale events and number of items sold per sale event over a time period, etc.
     * @param \Microsoft\ApplicationInsights\MetricConfigurations $metricConfigPresets A static attachment point for this extension method.
     * @return \Microsoft\ApplicationInsights\Metrics\MetricConfigurationForMeasurement The default  for measurement metrics.
     */
    public static function Measurement($metricConfigPresets) {}

    /**
     * Set the configuration returned from MetricConfigurations.Common.Measurement().
     * @param \Microsoft\ApplicationInsights\MetricConfigurations $metricConfigPresets Will be ignored.
     * @param \Microsoft\ApplicationInsights\Metrics\MetricConfigurationForMeasurement $defaultConfigurationForMeasurement Future default config.
     * @return void
     */
    public static function SetDefaultForMeasurement($metricConfigPresets, $defaultConfigurationForMeasurement) {}

}
