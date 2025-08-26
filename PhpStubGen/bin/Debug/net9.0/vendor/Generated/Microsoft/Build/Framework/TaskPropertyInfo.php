<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TaskPropertyInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Class which represents the parameter information from the using task as a strongly typed class.
 */
class TaskPropertyInfo
{
    /**
     * @var \System\Type
     * The type of the property
     */
    public $PropertyType;

    /**
     * @var string
     * Name of the property
     */
    public $Name;

    /**
     * @var bool
     * This task parameter is an output parameter (analogous to [Output] attribute)
     */
    public $Output;

    /**
     * @var bool
     * This task parameter is required (analogous to the [Required] attribute)
     */
    public $Required;

    /**
     * @var bool
     * This task parameter should be logged when LogTaskInputs is set. Defaults to true.
     */
    public $Log;

    /**
     * @var bool
     * When this task parameter is an item list, determines whether to log item metadata. Defaults to true.
     */
    public $LogItemMetadata;

}
