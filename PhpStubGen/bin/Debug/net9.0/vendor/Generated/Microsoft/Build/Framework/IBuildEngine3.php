<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IBuildEngine3
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface extends IBuildEngine to provide a method allowing building project files in parallel.
 */
interface IBuildEngine3 extends \Microsoft\Build\Framework\IBuildEngine2
{
    /**
     * @param array $projectFileNames
     * @param array $targetNames
     * @param array $globalProperties
     * @param array $removeGlobalProperties
     * @param array $toolsVersion
     * @param bool $returnTargetOutputs
     * @return \Microsoft\Build\Framework\BuildEngineResult
     */
    public function BuildProjectFilesInParallel($projectFileNames, $targetNames, $globalProperties, $removeGlobalProperties, $toolsVersion, $returnTargetOutputs);

    /**
     * Informs the system that this task has a long-running out-of-process component and other work can be done in the build while that work completes.
     * @return void
     */
    public function Yield();

    /**
     * Waits to reacquire control after yielding.
     * @return void
     */
    public function Reacquire();

}
