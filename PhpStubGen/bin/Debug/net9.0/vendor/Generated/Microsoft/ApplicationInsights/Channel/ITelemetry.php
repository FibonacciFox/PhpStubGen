<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Channel;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Channel.ITelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base telemetry type for application insights.
 */
interface ITelemetry
{
    /**
     * @property \System\DateTimeOffset $Timestamp Gets or sets date and time when telemetry was recorded.
     * @property \Microsoft\ApplicationInsights\DataContracts\TelemetryContext $Context Gets the context associated with this telemetry instance.
     * @property \Microsoft\ApplicationInsights\Extensibility\IExtension $Extension Gets or sets gets the extension used to extend this telemetry instance using new strongly typed object.
     * @property string $Sequence Gets or sets the value that defines absolute order of the telemetry item.
     */
    /**
     * Sanitizes the properties of the telemetry item based on DP constraints.
     * @return void
     */
    public function Sanitize();

    /**
     * Clones the telemetry object deeply, so that the original object and the clone share no state and can be modified independently.
     * @return \Microsoft\ApplicationInsights\Channel\ITelemetry The cloned object.
     */
    public function DeepClone();

    /**
     * Writes serialization info about the data class of the implementing type using the given
     * @param \Microsoft\ApplicationInsights\Extensibility\ISerializationWriter $serializationWriter
     * @return void
     */
    public function SerializeData($serializationWriter);

}
