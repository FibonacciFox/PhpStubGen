<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.TelemetryContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a context for sending telemetry to the Application Insights service. Learn more
 */
class TelemetryContext
{
    /**
     * @var string
     * Gets or sets the default instrumentation key for all  objects logged in this .
     */
    public $InstrumentationKey;

    /**
     * @var int
     * Gets or sets flags which controls events priority and endpoint behavior.
     */
    public $Flags;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\ComponentContext
     * Gets the object describing the component tracked by this .
     */
    public $Component;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\DeviceContext
     * Gets the object describing the device tracked by this .
     */
    public $Device;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\CloudContext
     * Gets the object describing the cloud tracked by this .
     */
    public $Cloud;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\SessionContext
     * Gets the object describing a user session tracked by this .
     */
    public $Session;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\UserContext
     * Gets the object describing a user tracked by this .
     */
    public $User;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\OperationContext
     * Gets the object describing a operation tracked by this . Learn more
     */
    public $Operation;

    /**
     * @var \Microsoft\ApplicationInsights\Extensibility\Implementation\LocationContext
     * Gets the object describing a location tracked by this .
     */
    public $Location;

    /**
     * Stores the raw object against the key specified. Use this to store raw objects from data collectors so that TelemetryInitializers can access them to extract additional details to enrich telemetry. Objects stored through this method are not automatically serialized and sent to the backend. They are shared (i.e not cloned) if multiple sinks are configured, so sinks should treat them as read-only.
     * @param string $key The key to store the object against.
     * @param \System\Object $rawObject Object to be stored.
     * @param bool $keepForInitializationOnly Boolean flag indicating if this object should be made available only during TelemetryInitializers. If set to true, then the object will not accessible in TelemetryProcessors and TelemetryChannel.
     * @return void
     */
    public function StoreRawObject($key, $rawObject, $keepForInitializationOnly = null) {}

}
