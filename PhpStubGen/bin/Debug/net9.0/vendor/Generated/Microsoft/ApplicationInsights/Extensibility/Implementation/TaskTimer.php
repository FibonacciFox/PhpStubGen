<?php
declare(strict_types=1);

namespace Microsoft\ApplicationInsights\Extensibility\Implementation;

/**
 * Stub generated from .NET type Microsoft.ApplicationInsights.Extensibility.Implementation.TaskTimer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Runs a task after a certain delay and log any error.
 */
class TaskTimer implements \System\IDisposable
{
    /**
     * @var \System\TimeSpan
     * Gets or sets the delay before the task starts.
     */
    public $Delay;

    /**
     * @var bool
     * Gets a value indicating whether value that indicates if a task has already started.
     */
    public $IsStarted;

    /**
     * Cancels the current task.
     * @return void
     */
    public function Cancel() {}

    /**
     * Releases unmanaged and - optionally - managed resources.
     * @return void
     */
    public function Dispose() {}

}
