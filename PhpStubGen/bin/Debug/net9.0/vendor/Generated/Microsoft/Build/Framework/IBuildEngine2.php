<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IBuildEngine2
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface extends IBuildEngine to provide a method allowing building project files in parallel.
 */
interface IBuildEngine2 extends \Microsoft\Build\Framework\IBuildEngine
{
    /**
     * @property bool $IsRunningMultipleNodes This property allows a task to query whether or not the system is running in single process mode or multi process mode. Single process mode (IsRunningMultipleNodes = false) is where the engine is initialized with the number of cpus = 1 and the engine is not a child engine. The engine is in multi process mode (IsRunningMultipleNodes = true) when the engine is initialized with a number of cpus > 1 or the engine is a child engine.
     */
    /**
     * This method allows tasks to initiate a build on a particular project file. If the build is successful, the outputs (if any) of the specified targets are returned.
     * @param string $projectFileName The project to build.
     * @param array $targetNames The targets in the project to build (can be null).
     * @param \System\Collections\IDictionary $globalProperties A hash table of additional global properties to apply to the child project (can be null).  The key and value should both be strings.
     * @param \System\Collections\IDictionary $targetOutputs The outputs of each specified target (can be null).
     * @param string $toolsVersion A tools version recognized by the Engine that will be used during this build (can be null).
     * @return bool true, if build was successful
     */
    public function BuildProjectFile($projectFileName, $targetNames, $globalProperties, $targetOutputs, $toolsVersion);

    /**
     * This method allows tasks to initiate a build on a particular project file. If the build is successful, the outputs (if any) of the specified targets are returned.
     * @param array $projectFileNames The project to build.
     * @param array $targetNames The targets in the project to build (can be null).
     * @param array $globalProperties An array of hashtables of additional global properties to apply to the child project (array entries can be null). The key and value in the hashtable should both be strings.
     * @param array $targetOutputsPerProject The outputs of each specified target (can be null).
     * @param array $toolsVersion A tools version recognized by the Engine that will be used during this build (can be null).
     * @param bool $useResultsCache If true the operation will only be run if the cache doesn't already contain the result. After the operation the result is stored in the cache
     * @param bool $unloadProjectsOnCompletion If true the project will be unloaded once the operation is completed
     * @return bool true, if build was successful
     */
    public function BuildProjectFilesInParallel($projectFileNames, $targetNames, $globalProperties, $targetOutputsPerProject, $toolsVersion, $useResultsCache, $unloadProjectsOnCompletion);

}
