<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.OperationTelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for telemetry types representing duration in time.
 */
abstract class OperationTelemetry implements \Microsoft\ApplicationInsights\Channel\ITelemetry, \Microsoft\ApplicationInsights\DataContracts\ISupportMetrics, \Microsoft\ApplicationInsights\DataContracts\ISupportProperties
{
    /**
     * @var \System\DateTimeOffset
     * Gets or sets the start time of the operation.
     */
    public $StartTime;

    /**
     * @var string
     * Gets or sets Operation ID.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the name of the operation.
     */
    public $Name;

    /**
     * @var \System\TimeSpan
     * Gets or sets the duration of the operation.
     */
    public $Duration;

    /**
     * @var \System\DateTimeOffset
     * Gets or sets the timestamp for the operation.
     */
    public $Timestamp;

    /**
     * @var \Microsoft\ApplicationInsights\DataContracts\TelemetryContext
     * Gets the object that contains contextual information about the application at the time when it handled the request.
     */
    public $Context;

    /**
     * @var string
     * Gets or sets the value that defines absolute order of the telemetry item.
     */
    public $Sequence;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\IExtension
     * Gets or sets gets the extension used to extend this telemetry instance using new strong typed object.
     */
    public $Extension;

    /**
     * Deeply clones a  object.
     * @return \Microsoft\ApplicationInsights\Channel\ITelemetry A cloned instance.
     */
    public function DeepClone() {}

    /**
     * @param \Microsoft\ApplicationInsights\Extensibility\ISerializationWriter $serializationWriter
     * @return void
     */
    public function SerializeData($serializationWriter) {}

    /**
     * @return \System\DateTimeOffset
     */
    public function get_Timestamp() {}

    /**
     * @param \System\DateTimeOffset $value
     * @return void
     */
    public function set_Timestamp($value) {}

    /**
     * @return \Microsoft\ApplicationInsights\DataContracts\TelemetryContext
     */
    public function get_Context() {}

    /**
     * @return \Microsoft\ApplicationInsights\Extensibility\IExtension
     */
    public function get_Extension() {}

    /**
     * @param \Microsoft\ApplicationInsights\Extensibility\IExtension $value
     * @return void
     */
    public function set_Extension($value) {}

    /**
     * @return string
     */
    public function get_Sequence() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_Sequence($value) {}

    /**
     * Sanitizes the properties of the telemetry item based on DP constraints.
     * @return void
     */
    public function Sanitize() {}

}
