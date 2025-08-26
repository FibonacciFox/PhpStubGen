<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IBuildEngine
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface exposes functionality on the build engine that is required for task authoring.
 */
interface IBuildEngine
{
    /**
     * @property bool $ContinueOnError Returns true if the ContinueOnError flag was set to true for this particular task in the project file.
     * @property int $LineNumberOfTaskNode Retrieves the line number of the task node within the project file that called it.
     * @property int $ColumnNumberOfTaskNode Retrieves the line number of the task node within the project file that called it.
     * @property string $ProjectFileOfTaskNode Returns the full path to the project file that contained the call to this task.
     */
    /**
     * Allows tasks to raise error events to all registered loggers. The build engine may perform some filtering or pre-processing on the events, before dispatching them.
     * @param \Microsoft\Build\Framework\BuildErrorEventArgs $e Details of event to raise.
     * @return void
     */
    public function LogErrorEvent($e);

    /**
     * Allows tasks to raise warning events to all registered loggers. The build engine may perform some filtering or pre-processing on the events, before dispatching them.
     * @param \Microsoft\Build\Framework\BuildWarningEventArgs $e Details of event to raise.
     * @return void
     */
    public function LogWarningEvent($e);

    /**
     * Allows tasks to raise message events to all registered loggers. The build engine may perform some filtering or pre-processing on the events, before dispatching them.
     * @param \Microsoft\Build\Framework\BuildMessageEventArgs $e Details of event to raise.
     * @return void
     */
    public function LogMessageEvent($e);

    /**
     * Allows tasks to raise custom events to all registered loggers. The build engine may perform some filtering or pre-processing on the events, before dispatching them.
     * @param \Microsoft\Build\Framework\CustomBuildEventArgs $e Details of event to raise.
     * @return void
     */
    public function LogCustomEvent($e);

    /**
     * This method allows tasks to initiate a build on a particular project file. If the build is successful, the outputs (if any) of the specified targets are returned.
     * @param string $projectFileName The project to build.
     * @param array $targetNames The targets in the project to build (can be null).
     * @param \System\Collections\IDictionary $globalProperties A hash table of additional global properties to apply to the child project (can be null).  The key and value should both be strings.
     * @param \System\Collections\IDictionary $targetOutputs The outputs of each specified target (can be null).
     * @return bool true, if build was successful
     */
    public function BuildProjectFile($projectFileName, $targetNames, $globalProperties, $targetOutputs);

}
