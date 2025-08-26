<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metric
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a zero- or multi-dimensional metric. Contains convenience methods to track, aggregate and send values. A Metric instance groups one or more MetricSeries that actually track and aggregate values along with naming and configuration attributes that identify the metric and define how it will be aggregated.
 */
class Metric
{
    /**
     * @var \Microsoft\ApplicationInsights\Metrics\MetricIdentifier
     * Gets the identifier of a metric groups together the MetricNamespace, the MetricId, and the dimensions of the metric, if any.
     */
    public $Identifier;

    /**
     * @var int
     * Gets the current number of metric series contained in this metric. Each metric contains a special zero-dimension series, plus one series per unique dimension-values combination.
     */
    public $SeriesCount;

    /**
     * @method void TrackValue(\System\Object $metricValue)
     * @method bool TrackValue(float $metricValue, string $dimension1Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value, string $dimension7Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value, string $dimension7Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value, string $dimension7Value, string $dimension8Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value, string $dimension7Value, string $dimension8Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value, string $dimension7Value, string $dimension8Value, string $dimension9Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value, string $dimension7Value, string $dimension8Value, string $dimension9Value)
     * @method bool TrackValue(float $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value, string $dimension7Value, string $dimension8Value, string $dimension9Value, string $dimension10Value)
     * @method bool TrackValue(\System\Object $metricValue, string $dimension1Value, string $dimension2Value, string $dimension3Value, string $dimension4Value, string $dimension5Value, string $dimension6Value, string $dimension7Value, string $dimension8Value, string $dimension9Value, string $dimension10Value)
     */
    /**
     * Tracks the specified value. An aggregate representing tracked values will be automatically sent to the cloud ingestion endpoint at the end of each aggregation period. This method uses the zero-dimensional MetricSeries associated with this metric. Use TrackValue(..) to track values into MetricSeries associated with specific dimension-values in multi-dimensional metrics.
     * @param float $metricValue The value to be aggregated.
     * @return void
     */
    public function TrackValue($metricValue) {}

}
