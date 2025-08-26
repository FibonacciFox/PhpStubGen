<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.RequestTelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates information about a web request handled by the application.
 */
class RequestTelemetry extends \Microsoft\ApplicationInsights\Extensibility\Implementation\OperationTelemetry implements \Microsoft\ApplicationInsights\DataContracts\ISupportSampling, \Microsoft\ApplicationInsights\Channel\IAiSerializableTelemetry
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
     * Gets the object that contains contextual information about the application at the time when it handled the request.
     */
    public $Context;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\IExtension
     * Gets or sets gets the extension used to extend this telemetry instance using new strong typed object.
     */
    public $Extension;

    /**
     * @var string
     * Gets or sets Request ID.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets human-readable name of the requested page.
     */
    public $Name;

    /**
     * @var string
     * Gets or sets response code returned by the application after handling the request.
     */
    public $ResponseCode;

    /**
     * @var \System\TimeSpan
     * Gets or sets the amount of time it took the application to handle the request.
     */
    public $Duration;

    /**
     * @var \System\Uri
     * Gets or sets request url (optional).
     */
    public $Url;

    /**
     * @var string
     * Gets or sets the HTTP method of the request.
     */
    public $HttpMethod;

    /**
     * @var string
     * Gets or sets the source for the request telemetry object. This often is a hashed instrumentation key identifying the caller.
     */
    public $Source;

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
     * @return string
     */
    public function get_TelemetryName() {}

    /**
     * @return string
     */
    public function get_BaseType() {}

}
