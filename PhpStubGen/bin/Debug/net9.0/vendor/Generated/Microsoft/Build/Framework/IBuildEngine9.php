<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IBuildEngine9
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface extends  to provide resource management API to tasks.
 */
interface IBuildEngine9 extends \Microsoft\Build\Framework\IBuildEngine8
{
    /**
     * If a task launches multiple parallel processes, it should ask how many cores it can use.
     * @param int $requestedCores The number of cores a task can potentially use.
     * @return int The number of cores a task is allowed to use.
     */
    public function RequestCores($requestedCores);

    /**
     * A task should notify the build manager when all or some of the requested cores are not used anymore. When task is finished, the cores it requested are automatically released.
     * @param int $coresToRelease Number of cores no longer in use.
     * @return void
     */
    public function ReleaseCores($coresToRelease);

}
