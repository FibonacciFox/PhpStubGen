<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.AutocollectedMetricsExtractor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extracts auto-collected, pre-aggregated (aka. "standard") metrics from telemetry. Metric Extractors participate in the telemetry pipeline as telemetry processors. They examine telemetry items going through the pipeline and create pre-aggregated metrics based on the encountered items. The metrics can be anything. For example, one may choose to extract a metric for "Request Duration" from RequestTelemetry items. Or one may choose to create a metric "Cows Sold" from specific user-tracked EventTelemetry items that contain respective information.  Metric Extractors should be placed into the pipeline after telemetry initializers and before any telemetry processors that may perform any kind of filtering, e.g. before any sampling processors. Placing metric extractors after any filters will prevent them from seeing all potentially relevant telemetry which will skew the extracted metrics.  This extractor is responsible for aggregating auto-collected, pre-aggregated (aka. "standard") metrics, such as failed request count, dependency call durations and similar. Users may use the same pattern to create their own extractors for any metrics they want from any kind of telemetry. This extractor contains several implementations of the (internal) ISpecificAutocollectedMetricsExtractor-interface to which it delegates the aggregation of particular metrics. All those implementations share the same (dedicated) -instance for metric aggregation.
 */
class AutocollectedMetricsExtractor implements \Microsoft\ApplicationInsights\Extensibility\ITelemetryProcessor, \Microsoft\ApplicationInsights\Extensibility\ITelemetryModule, \System\IDisposable
{
    /**
     * @var int
     * Gets or sets the -property. See the remarks for the -class for more info.
     */
    public $MaxDependencyTypesToDiscover;

    /**
     * This class implements the  interface by defining this method. It will be called by the infrastructure when the telemetry pipeline is being built. This will ensure that the extractor is initialized using the same  as the rest of the pipeline. Specifically, this will also ensure that the  used internally for sending extracted metrics uses the same configuration.
     * @param \Microsoft\ApplicationInsights\Extensibility\TelemetryConfiguration $configuration The telemetric configuration to be used by this extractor.
     * @return void
     */
    public function Initialize($configuration) {}

    /**
     * This class implements the  interface by defining this method. This method will be called by the pipeline for each telemetry item that goes through it. It invokes  to actually do the extraction.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $item The telemetry item from which the metrics will be extracted.
     * @return void
     */
    public function Process($item) {}

    /**
     * Disposes this telemetry extractor.
     * @return void
     */
    public function Dispose() {}

}
