<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Channel;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Channel.InMemoryChannel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a communication channel for sending telemetry to Application Insights via HTTPS. There will be a buffer that will not be persisted, to enforce the queued telemetry items to be sent,  should be called.
 */
class InMemoryChannel implements \Microsoft\ApplicationInsights\Channel\ITelemetryChannel
{
    /**
     * @var \System\TimeSpan
     * Gets or sets the sending interval. Once the interval expires, serializes the accumulated telemetry items for transmission and sends it over the wire.
     */
    public $SendingInterval;

    /**
     * @var string
     * Gets or sets the HTTP address where the telemetry is sent.
     */
    public $EndpointAddress;

    /**
     * @var int
     * Gets or sets the maximum number of telemetry items will accumulate in a memory before the  serializing them for transmission to Application Insights. This is not a hard limit on how many unsent items can be in the buffer.
     */
    public $MaxTelemetryBufferCapacity;

    /**
     * @var int
     * Gets or sets the maximum number of telemetry items that can be in the backlog to send. This is a hard limit and Items will be dropped by the  once this limit is hit until items are drained from the buffer.
     */
    public $BacklogSize;

    /**
     * @method void Flush(\System\TimeSpan $timeout)
     */
    /**
     * Sends an instance of ITelemetry through the channel.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $item
     * @return void
     */
    public function Send($item) {}

    /**
     * Will send all the telemetry items stored in the memory.
     * @return void
     */
    public function Flush() {}

    /**
     * Disposing the channel.
     * @return void
     */
    public function Dispose() {}

    /**
     * @return string
     */
    public function get_EndpointAddress() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_EndpointAddress($value) {}

}
