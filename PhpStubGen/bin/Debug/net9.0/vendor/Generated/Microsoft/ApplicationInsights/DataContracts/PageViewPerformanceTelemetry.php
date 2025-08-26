<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.PageViewPerformanceTelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Telemetry type used to track page load performance.
 */
class PageViewPerformanceTelemetry implements \Microsoft\ApplicationInsights\Channel\ITelemetry, \Microsoft\ApplicationInsights\DataContracts\ISupportProperties, \Microsoft\ApplicationInsights\DataContracts\ISupportSampling, \Microsoft\ApplicationInsights\Channel\IAiSerializableTelemetry
{
    /**
     * @var \System\DateTimeOffset
     * Gets or sets date and time when event was recorded.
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
     * Gets or sets page view ID.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the name of the page.
     */
    public $Name;

    /**
     * @var \System\Uri
     * Gets or sets the page view Uri.
     */
    public $Url;

    /**
     * @var \System\TimeSpan
     * Gets or sets the page view duration.
     */
    public $Duration;

    /**
     * @var \System\TimeSpan
     * Gets or sets the page DOM processing time.
     */
    public $DomProcessing;

    /**
     * @var \System\TimeSpan
     * Gets or sets the page loading total time.
     */
    public $PerfTotal;

    /**
     * @var \System\TimeSpan
     * Gets or sets the page load network time.
     */
    public $NetworkConnect;

    /**
     * @var \System\TimeSpan
     * Gets or sets the page load send request time.
     */
    public $SentRequest;

    /**
     * @var \System\TimeSpan
     * Gets or sets the page load recieve response duration.
     */
    public $ReceivedResponse;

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
