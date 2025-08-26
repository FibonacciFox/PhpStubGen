<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\DataContracts;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.DataContracts.DependencyTelemetry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The class that represents information about the collected dependency. Learn more.
 */
class DependencyTelemetry extends \Microsoft\ApplicationInsights\Extensibility\Implementation\OperationTelemetry implements \Microsoft\ApplicationInsights\DataContracts\ISupportSampling, \Microsoft\ApplicationInsights\Channel\IAiSerializableTelemetry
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
     * Gets or sets gets the extension used to extend this telemetry instance using new strongly typed object.
     */
    public $Extension;

    /**
     * @var string
     * Gets or sets Dependency ID.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the Result Code.
     */
    public $ResultCode;

    /**
     * @var string
     * Gets or sets resource name.
     */
    public $Name;

    /**
     * @var string
     * Gets or sets text of SQL command or empty it not applicable.
     */
    public $CommandName;

    /**
     * @var string
     * Gets or sets data associated with the current dependency instance. Command name/statement for SQL dependency, URL for http dependency.
     */
    public $Data;

    /**
     * @var string
     * Gets or sets target of dependency call. SQL server name, url host, etc.
     */
    public $Target;

    /**
     * @var string
     * Gets or sets the dependency type name.
     */
    public $DependencyTypeName;

    /**
     * @var string
     * Gets or sets the dependency type name.
     */
    public $Type;

    /**
     * @var \System\TimeSpan
     * Gets or sets the amount of time it took the application to handle the request.
     */
    public $Duration;

    /**
     * @var string
     * Gets or sets the dependency kind, like SQL, HTTP, Azure, etc.
     */
    public $DependencyKind;

    /**
     * Deeply clones a  object.
     * @return \Microsoft\ApplicationInsights\Channel\ITelemetry A cloned instance.
     */
    public function DeepClone() {}

    /**
     * Sets the operation detail specific against the key specified. Objects set through this method are not automatically serialized and sent to the backend.
     * @param string $key The key to store the detail against.
     * @param \System\Object $detail Detailed information collected by the tracked operation.
     * @return void
     */
    public function SetOperationDetail($key, $detail) {}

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
