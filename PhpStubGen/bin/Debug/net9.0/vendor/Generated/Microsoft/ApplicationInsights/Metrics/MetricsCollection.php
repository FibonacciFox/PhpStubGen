<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.MetricsCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * @ToDo: Complete documentation before stable release. {092}
 */
class MetricsCollection
{
    /**
     * @var int
     * Gets @ToDo: Complete documentation before stable release. {304}
     */
    public $Count;

    /**
     * @var bool
     * Gets a value indicating whether @ToDo: Complete documentation before stable release. {712}
     */
    public $IsReadOnly;

    /**
     * @method bool Contains(\Microsoft\ApplicationInsights\Metrics\MetricIdentifier $metricIdentifier)
     * @method bool Remove(\Microsoft\ApplicationInsights\Metrics\MetricIdentifier $metricIdentifier)
     */
    /**
     * @ToDo: Complete documentation before stable release. {799}
     * @param \Microsoft\ApplicationInsights\Metrics\MetricIdentifier $metricIdentifier @ToDo: Complete documentation before stable release. {564}
     * @param \Microsoft\ApplicationInsights\Metrics\MetricConfiguration $metricConfiguration @ToDo: Complete documentation before stable release. {324}
     * @return \Microsoft\ApplicationInsights\Metric @ToDo: Complete documentation before stable release. {708}
     */
    public function GetOrCreate($metricIdentifier, $metricConfiguration) {}

    /**
     * @ToDo: Complete documentation before stable release. {200}
     * @return void
     */
    public function Clear() {}

    /**
     * @ToDo: Complete documentation before stable release. {628}
     * @param \Microsoft\ApplicationInsights\Metric $metric @ToDo: Complete documentation before stable release. {398}
     * @return bool @ToDo: Complete documentation before stable release. {479}
     */
    public function Contains($metric) {}

    /**
     * @ToDo: Complete documentation before stable release. {200}
     * @param array $array @ToDo: Complete documentation before stable release. {377}
     * @param int $arrayIndex @ToDo: Complete documentation before stable release. {290}
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

    /**
     * @ToDo: Complete documentation before stable release. {040}
     * @param \Microsoft\ApplicationInsights\Metric $metric @ToDo: Complete documentation before stable release. {667}
     * @return bool @ToDo: Complete documentation before stable release. {197}
     */
    public function Remove($metric) {}

}
