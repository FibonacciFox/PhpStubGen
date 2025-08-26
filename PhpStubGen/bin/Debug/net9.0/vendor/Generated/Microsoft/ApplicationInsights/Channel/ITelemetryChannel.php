<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Channel;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Channel.ITelemetryChannel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a communication channel for sending telemetry to application insights.
 */
interface ITelemetryChannel extends \System\IDisposable
{
    /**
     * @property string $EndpointAddress Gets or sets the endpoint address of the channel.
     */
    /**
     * Sends an instance of ITelemetry through the channel.
     * @param \Microsoft\ApplicationInsights\Channel\ITelemetry $item
     * @return void
     */
    public function Send($item);

    /**
     * Flushes the in-memory buffer.
     * @return void
     */
    public function Flush();

}
