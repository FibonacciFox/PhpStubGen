<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TaskCommandLineEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class is used by tasks to log their command lines. This class extends so that command lines can be logged as messages. Logging a command line is only relevant for tasks that wrap an underlying executable/tool, or emulate a shell command. Tasks that have no command line equivalent should not raise this extended message event.
 */
class TaskCommandLineEventArgs extends \Microsoft\Build\Framework\BuildMessageEventArgs
{
    /**
     * @var string
     * Gets the task command line associated with this event.
     */
    public $CommandLine;

    /**
     * @var string
     * Gets the name of the task that raised this event.
     */
    public $TaskName;

}
