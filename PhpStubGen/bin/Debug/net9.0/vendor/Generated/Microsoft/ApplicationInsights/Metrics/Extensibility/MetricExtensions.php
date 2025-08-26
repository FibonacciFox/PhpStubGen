<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Metrics\Extensibility;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Metrics.Extensibility.MetricExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * There are some APIs on Metric that we hide from Intellisense by making them internal until the ..Extensibility namespace is imported. This class exposes them.
 */
abstract class MetricExtensions
{
    /**
     * Exposes the Configuration property for users who imported the Microsoft.ApplicationInsights.Metrics.Extensibility namespace.
     * @param \Microsoft\ApplicationInsights\Metric $metric @ToDo: Complete documentation before stable release. {753}
     * @return \Microsoft\ApplicationInsights\Metrics\MetricConfiguration @ToDo: Complete documentation before stable release. {527}
     */
    public static function GetConfiguration($metric) {}

}
