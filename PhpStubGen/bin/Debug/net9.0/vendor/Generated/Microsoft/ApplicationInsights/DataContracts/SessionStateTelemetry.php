<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.SessionStateTelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Telemetry type used to track user sessions.
 */
class SessionStateTelemetry implements \Microsoft\ApplicationInsights\Channel\ITelemetry, \Microsoft\ApplicationInsights\Channel\IAiSerializableTelemetry
{
    /**
     * @var \System\DateTimeOffset
     * Gets or sets the date and time the session state was recorded.
     */
    public $Timestamp;

    /**
     * @var \Microsoft\ApplicationInsights\DataContracts\TelemetryContext
     * Gets the  of the application when the session state was recorded.
     */
    public $Context;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\IExtension
     * Gets or sets gets the extension used to extend this telemetry instance using new strong typed object.
     */
    public $Extension;

    /**
     * @var string
     * Gets or sets the value that defines absolute order of the telemetry item.
     */
    public $Sequence;

    /**
     * @var \Microsoft\ApplicationInsights\DataContracts\SessionState
     * Gets or sets the value describing state of the user session.
     */
    public $State;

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

    /**
     * @return string
     */
    public function get_TelemetryName() {}

    /**
     * @return string
     */
    public function get_BaseType() {}

}
