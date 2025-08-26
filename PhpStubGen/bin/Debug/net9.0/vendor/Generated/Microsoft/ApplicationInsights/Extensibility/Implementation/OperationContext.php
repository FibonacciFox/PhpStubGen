<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.OperationContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates information about an operation. Operation normally reflects an end to end scenario that starts from a user action (e.g. button click).
 */
class OperationContext
{
    /**
     * @var string
     * Gets or sets the application-defined operation ID for the topmost operation.
     */
    public $Id;

    /**
     * @var string
     * Gets or sets the parent operation ID.
     */
    public $ParentId;

    /**
     * @var string
     * Gets or sets the correlation vector for the current telemetry item.
     */
    public $CorrelationVector;

    /**
     * @var string
     * Gets or sets the application-defined topmost operation's name.
     */
    public $Name;

    /**
     * @var string
     * Gets or sets the application-defined operation SyntheticSource.
     */
    public $SyntheticSource;

}
