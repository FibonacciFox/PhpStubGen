<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.TelemetryClient
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Send events, metrics and other telemetry to the Application Insights service. Learn more
 */
class TelemetryClient
{
    /**
     * @var \Microsoft\ApplicationInsights\DataContracts\TelemetryContext
     * Gets the current context that will be used to augment telemetry you send.
     */
    public $Context;

    /**
     * @var string
     * Gets or sets the default instrumentation key for all  objects logged in this .
     */
    public $InstrumentationKey;

    /**
     * @method void TrackTrace(string $message, \Microsoft\ApplicationInsights\DataContracts\SeverityLevel $severityLevel)
     * @method void TrackTrace(\Microsoft\ApplicationInsights\DataContracts\TraceTelemetry $telemetry)
     * @method void TrackDependency(string $dependencyName, string $data, \System\DateTimeOffset $startTime, \System\TimeSpan $duration, bool $success)
     * @method void TrackDependency(string $dependencyTypeName, string $dependencyName, string $data, \System\DateTimeOffset $startTime, \System\TimeSpan $duration, bool $success)
     * @method void TrackDependency(string $dependencyTypeName, string $target, string $dependencyName, string $data, \System\DateTimeOffset $startTime, \System\TimeSpan $duration, string $resultCode, bool $success)
     * @method void TrackPageView(\Microsoft\ApplicationInsights\DataContracts\PageViewTelemetry $telemetry)
     * @method void TrackRequest(string $name, \System\DateTimeOffset $startTime, \System\TimeSpan $duration, string $responseCode, bool $success)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration, \Microsoft\ApplicationInsights\MetricAggregationScope $aggregationScope)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration, \Microsoft\ApplicationInsights\MetricAggregationScope $aggregationScope)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration, \Microsoft\ApplicationInsights\MetricAggregationScope $aggregationScope)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name, string $dimension3Name)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name, string $dimension3Name, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name, string $dimension3Name, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration, \Microsoft\ApplicationInsights\MetricAggregationScope $aggregationScope)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name, string $dimension3Name, string $dimension4Name)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name, string $dimension3Name, string $dimension4Name, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(string $metricId, string $dimension1Name, string $dimension2Name, string $dimension3Name, string $dimension4Name, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration, \Microsoft\ApplicationInsights\MetricAggregationScope $aggregationScope)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(\Microsoft\ApplicationInsights\Metrics\MetricIdentifier $metricIdentifier)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(\Microsoft\ApplicationInsights\Metrics\MetricIdentifier $metricIdentifier, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration)
     * @method \Microsoft\ApplicationInsights\Metric GetMetric(\Microsoft\ApplicationInsights\Metrics\MetricIdentifier $metricIdentifier, \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration, \Microsoft\ApplicationInsights\MetricAggregationScope $aggregationScope)
     */
    /**
     * Check to determine if the tracking is enabled.
     * @return bool
     */
    public function IsEnabled() {}

    /**
     * Send an  for display in Diagnostic Search and in the Analytics Portal. Create a separate  instance for each call to .
     * @param \Microsoft\ApplicationInsights\DataContracts\EventTelemetry $telemetry An event log item.
     * @return void
     */
    public function TrackEvent($telemetry) {}

    /**
     * Send a trace message for display in Diagnostic Search.
     * @param string $message Message to display.
     * @return void
     */
    public function TrackTrace($message) {}

    /**
     * This method is deprecated. Metrics should always be pre-aggregated across a time period before being sent. Use one of the GetMetric(..) overloads to get a metric object for accessing SDK pre-aggregation capabilities. If you are implementing your own pre-aggregation logic, you can use the Track(ITelemetry metricTelemetry) method to send the resulting aggregates. If your application requires sending a separate telemetry item at every occasion without aggregation across time, you likely have a use case for event telemetry; see .
     * @param \Microsoft\ApplicationInsights\DataContracts\MetricTelemetry $telemetry The metric telemetry item.
     * @return void
     */
    public function TrackMetric($telemetry) {}

    /**
     * Send an  for display in Diagnostic Search. Create a separate  instance for each call to
     * @param \Microsoft\ApplicationInsights\DataContracts\ExceptionTelemetry $telemetry
     * @return void
     */
    public function TrackException($telemetry) {}

    /**
     * Send information about external dependency call in the application. Create a separate  instance for each call to
     * @param \Microsoft\ApplicationInsights\DataContracts\DependencyTelemetry $telemetry
     * @return void
     */
    public function TrackDependency($telemetry) {}

    /**
     * Send information about availability of an application. Create a separate  instance for each call to
     * @param \Microsoft\ApplicationInsights\DataContracts\AvailabilityTelemetry $telemetry
     * @return void
     */
    public function TrackAvailability($telemetry) {}

    /**
     * This method is an internal part of Application Insights infrastructure. Do not call.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $telemetry
     * @return void
     */
    public function Track($telemetry) {}

    /**
     * This method is an internal part of Application Insights infrastructure. Do not call.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $telemetry Telemetry item to initialize instrumentation key.
     * @return void
     */
    public function InitializeInstrumentationKey($telemetry) {}

    /**
     * This method is an internal part of Application Insights infrastructure. Do not call.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $telemetry Telemetry item to initialize.
     * @return void
     */
    public function Initialize($telemetry) {}

    /**
     * Send information about the page viewed in the application.
     * @param string $name Name of the page.
     * @return void
     */
    public function TrackPageView($name) {}

    /**
     * Send information about a request handled by the application. Create a separate  instance for each call to .
     * @param \Microsoft\ApplicationInsights\DataContracts\RequestTelemetry $request
     * @return void
     */
    public function TrackRequest($request) {}

    /**
     * Flushes the in-memory buffer and any metrics being pre-aggregated.
     * @return void
     */
    public function Flush() {}

    /**
     * Gets or creates a metric container that you can use to track, aggregate and send metric values. Optionally specify a metric configuration to control how the tracked values are aggregated.
     * @param string $metricId The ID (name) of the metric. (The namespace specified in  will be used. To specify another namespace, user an overload that takes a MetricIdentifier parameter instead.)
     * @return \Microsoft\ApplicationInsights\Metric A Metric with the specified ID and dimensions. If you call this method several times with the same metric ID and dimensions for a given aggregation scope, you will receive the same instance of Metric.
     */
    public function GetMetric($metricId) {}

}
