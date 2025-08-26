<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ICancelableTask
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface for tasks which can be cancelled.
 */
interface ICancelableTask extends \Microsoft\Build\Framework\ITask
{
    /**
     * Instructs the task to exit as soon as possible, or to immediately exit if Execute is invoked after this method.
     * @return void
     */
    public function Cancel();

}
