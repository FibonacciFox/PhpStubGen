<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation\Tracing;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.Tracing.IHeartbeatPropertyManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an implementation for management of the heartbeat feature of the Application Insights SDK meant for public consumption. Add/Set properties, disable/enable the heartbeat, and set the interval between heartbeat pulses.  If a module is present in the SDK at runtime that implements this interface, the heartbeat feature can be extended or configured as necessary.
 */
interface IHeartbeatPropertyManager
{
    /**
     * @property bool $IsHeartbeatEnabled Gets or sets a value indicating whether or not the Heartbeat feature is disabled.
     * @property \System\TimeSpan $HeartbeatInterval Gets or sets the delay between heartbeats.
     */
    /**
     * Add a new Heartbeat property to the payload sent with each heartbeat.
     * @param string $propertyName
     * @param string $propertyValue
     * @param bool $isHealthy
     * @return bool
     */
    public function AddHeartbeatProperty($propertyName, $propertyValue, $isHealthy);

}
