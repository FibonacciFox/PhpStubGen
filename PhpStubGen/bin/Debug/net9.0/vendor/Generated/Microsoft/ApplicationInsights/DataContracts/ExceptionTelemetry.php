<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.ExceptionTelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Telemetry type used to track exceptions. This will capture TypeName, Message, and CallStack. Learn more
 */
class ExceptionTelemetry implements \Microsoft\ApplicationInsights\Channel\ITelemetry, \Microsoft\ApplicationInsights\DataContracts\ISupportProperties, \Microsoft\ApplicationInsights\DataContracts\ISupportSampling, \Microsoft\ApplicationInsights\DataContracts\ISupportMetrics, \Microsoft\ApplicationInsights\Channel\IAiSerializableTelemetry
{
    /**
     * @var \System\DateTimeOffset
     * Gets or sets date and time when telemetry was recorded.
     */
    public $Timestamp;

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
     * @var string
     * Gets or sets the problemId.
     */
    public $ProblemId;

    /**
     * @var \Microsoft\ApplicationInsights\DataContracts\ExceptionHandledAt
     * Gets or sets the value indicated where the exception was handled.
     */
    public $HandledAt;

    /**
     * @var \System\Exception
     * Gets or sets the original exception tracked by this .
     */
    public $Exception;

    /**
     * @var string
     * Gets or sets ExceptionTelemetry message.
     */
    public $Message;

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
     * Set parsedStack from an array of StackFrame objects.
     * @param array $frames
     * @return void
     */
    public function SetParsedStack($frames) {}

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
