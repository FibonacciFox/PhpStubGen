<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TaskFinishedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Arguments for task finished events
 */
class TaskFinishedEventArgs extends \Microsoft\Build\Framework\BuildStatusEventArgs
{
    /**
     * @var string
     * Task Name
     */
    public $TaskName;

    /**
     * @var bool
     * True if target built successfully, false otherwise
     */
    public $Succeeded;

    /**
     * @var string
     * Project file associated with event.
     */
    public $ProjectFile;

    /**
     * @var string
     * MSBuild file where this task was defined.
     */
    public $TaskFile;

    /**
     * @var string
     */
    public $Message;

}
