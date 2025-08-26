<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IEventSource3
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface defines the events raised by the build engine. Loggers use this interface to subscribe to the events they are interested in receiving.
 */
interface IEventSource3 extends \Microsoft\Build\Framework\IEventSource2
{
    /**
     * Should evaluation events include generated metaprojects?
     * @return void
     */
    public function IncludeEvaluationMetaprojects();

    /**
     * Should evaluation events include profiling information?
     * @return void
     */
    public function IncludeEvaluationProfiles();

    /**
     * Should task events include task inputs?
     * @return void
     */
    public function IncludeTaskInputs();

}
