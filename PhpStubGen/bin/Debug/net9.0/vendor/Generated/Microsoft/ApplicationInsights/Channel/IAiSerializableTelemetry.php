<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Channel;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Channel.IAiSerializableTelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface defines Telemetry objects that are intended to be serialized for the Application Insights Ingestion Endpoint.
 */
interface IAiSerializableTelemetry
{
    /**
     * @property string $TelemetryName Gets the name of the Telemetry. Used internally for serialization.
     * @property string $BaseType Gets the name of the TelemetryType. Typically the datatype of the internal Data property. Used internally for serialization.
     */
}
