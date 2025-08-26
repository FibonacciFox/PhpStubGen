<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TaskStartedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for task started events
 */
class TaskStartedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var string
     * Task name.
     */
    public $TaskName;

    /**
     * @var string
     * Project file associated with event.
     */
    public $ProjectFile;

    /**
     * @var string
     * MSBuild file in which this task was invoked.
     */
    public $TaskFile;

    /**
     * @var int
     * Line number of the task invocation in the project file.
     */
    public $LineNumber;

    /**
     * @var int
     * Column number of the task invocation in the project file.
     */
    public $ColumnNumber;

    /**
     * @var string
     * The location of the assembly containing the implementation of the task.
     */
    public $TaskAssemblyLocation;

    /**
     * @var string
     */
    public $Message;

}
