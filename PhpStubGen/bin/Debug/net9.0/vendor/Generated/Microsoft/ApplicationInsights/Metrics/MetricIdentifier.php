<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.MetricIdentifier
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * @ToDo: Complete documentation before stable release. {085}
 */
class MetricIdentifier
{
    /**
     * @var string
     * Gets or sets this is what metric namespace will be set to if it is not specified.
     */
    public static $DefaultMetricNamespace;

    /**
     * @var string
     * Gets the namespace of this metric.
     */
    public $MetricNamespace;

    /**
     * @var string
     * Gets the ID (name) of this metric.
     */
    public $MetricId;

    /**
     * @var int
     * Gets the dimensionality of this metric.
     */
    public $DimensionsCount;

    /**
     * @method bool Equals(\Microsoft\ApplicationInsights\Metrics\MetricIdentifier $otherMetricIdentifier)
     */
    /**
     * Gets the name of a dimension identified by the specified 1-based dimension index. For zero-dimensional metrics, this method will always fail.
     * @param int $dimensionNumber 1-based dimension number. Allowed values are 1 through 10.
     * @return string The name of the specified dimension.
     */
    public function GetDimensionName($dimensionNumber) {}

    /**
     * @ToDo: Complete documentation before stable release. {530}
     * @return string @ToDo: Complete documentation before stable release. {986}
     */
    public function ToString() {}

    /**
     * Gets the hash code for this MetricIdentifier instance.
     * @return int Hash code for this MetricIdentifier instance.
     */
    public function GetHashCode() {}

    /**
     * Determines whether the specified object is a MetricIdentifier that is equal to this MetricIdentifier based on the respective metric namespaces, metric IDs and the number and the names of dimensions.
     * @param \System\Object $otherObj Another object.
     * @return bool Whether the specified other object is equal to this object based on the respective namespaces, IDs and dimension names.
     */
    public function Equals($otherObj) {}

}
