<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.OperationTelemetryExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension functions to operation telemetry that start and stop the timer.
 */
abstract class OperationTelemetryExtensions
{
    /**
     * @method void Start(\Microsoft\ApplicationInsights\Extensibility\Implementation\OperationTelemetry $telemetry, int $timestamp)
     * @method void Stop(\Microsoft\ApplicationInsights\Extensibility\Implementation\OperationTelemetry $telemetry, int $timestamp)
     */
    /**
     * An extension to telemetry item that starts the timer for the respective telemetry.
     * @param \Microsoft\ApplicationInsights\Extensibility\Implementation\OperationTelemetry $telemetry Telemetry item object that calls this extension method.
     * @return void
     */
    public static function Start($telemetry) {}

    /**
     * An extension method to telemetry item that stops the timer and computes the duration of the request or dependency.
     * @param \Microsoft\ApplicationInsights\Extensibility\Implementation\OperationTelemetry $telemetry Telemetry item object that calls this extension method.
     * @return void
     */
    public static function Stop($telemetry) {}

    /**
     * Generate random operation Id and set it to OperationContext.
     * @param \Microsoft\ApplicationInsights\Extensibility\Implementation\OperationTelemetry $telemetry Telemetry to initialize Operation id for.
     * @return void
     */
    public static function GenerateOperationId($telemetry) {}

}
