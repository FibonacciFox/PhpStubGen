<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ITask
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface defines a "task" in the build system. A task is an atomic unit of build operation. All task classes must implement this interface to be recognized by the build engine.
 */
interface ITask
{
    /**
     * @property \Microsoft\Build\Framework\IBuildEngine $BuildEngine This property is set by the build engine to allow a task to call back into it.
     * @property \Microsoft\Build\Framework\ITaskHost $HostObject The build engine sets this property if the host IDE has associated a host object with this particular task.
     */
    /**
     * This method is called by the build engine to begin task execution. A task uses the return value to indicate whether it was successful. If a task throws an exception out of this method, the engine will automatically assume that the task has failed.
     * @return bool true, if successful
     */
    public function Execute();

}
