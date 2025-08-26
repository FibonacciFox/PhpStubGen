<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ITaskFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface that a task factory Instance should implement
 */
interface ITaskFactory
{
    /**
     * @property string $FactoryName Gets the name of the factory.
     * @property \System\Type $TaskType Gets the type of the task this factory will instantiate.  Implementations must return a value for this property.
     */
    /**
     * Get the descriptions for all the task's parameters.
     * @return array A non-null array of property descriptions.
     */
    public function GetTaskParameters();

    /**
     * Create an instance of the task to be used.
     * @param \Microsoft\Build\Framework\IBuildEngine $taskFactoryLoggingHost The task factory logging host will log messages in the context of the task.
     * @return \Microsoft\Build\Framework\ITask The generated task, or null if the task failed to be created.
     */
    public function CreateTask($taskFactoryLoggingHost);

    /**
     * Cleans up any context or state that may have been built up for a given task.
     * @param \Microsoft\Build\Framework\ITask $task The task to clean up.
     * @return void
     */
    public function CleanupTask($task);

}
