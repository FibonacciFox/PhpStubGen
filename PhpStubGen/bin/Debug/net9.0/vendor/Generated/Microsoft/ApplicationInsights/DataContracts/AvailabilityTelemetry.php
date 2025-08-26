<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.AvailabilityTelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Telemetry type used for availability web test results. Contains a time and message and optionally some additional metadata. Learn more
 */
class AvailabilityTelemetry implements \Microsoft\ApplicationInsights\Channel\ITelemetry, \Microsoft\ApplicationInsights\DataContracts\ISupportProperties, \Microsoft\ApplicationInsights\DataContracts\ISupportMetrics, \Microsoft\ApplicationInsights\Channel\IAiSerializableTelemetry
{
    /**
     * @var string
     * Gets or sets the test run id.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the test name.
     */
    public $Name;

    /**
     * @var \System\TimeSpan
     * Gets or sets availability test duration.
     */
    public $Duration;

    /**
     * @var bool
     * Gets or sets a value indicating whether the availability test was successful or not.
     */
    public $Success;

    /**
     * @var string
     * Gets or sets location where availability test was run.
     */
    public $RunLocation;

    /**
     * @var string
     * Gets or sets the error message.
     */
    public $Message;

    /**
     * @var string
     * Gets or sets the value that defines absolute order of the telemetry item.
     */
    public $Sequence;

    /**
     * @var \Microsoft\ApplicationInsights\DataContracts\TelemetryContext
     * Gets the context associated with the current telemetry item.
     */
    public $Context;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\IExtension
     * Gets or sets gets the extension used to extend this telemetry instance using new strong typed object.
     */
    public $Extension;

    /**
     * @var \System\DateTimeOffset
     * Gets or sets date and time when telemetry was recorded.
     */
    public $Timestamp;

    /**
     * Deeply clones an   object.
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

    /**
     * @return string
     */
    public function get_TelemetryName() {}

    /**
     * @return string
     */
    public function get_BaseType() {}

}
