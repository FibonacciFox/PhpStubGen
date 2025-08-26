<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IEventSource4
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface defines the events raised by the build engine. Loggers use this interface to subscribe to the events they are interested in receiving.
 */
interface IEventSource4 extends \Microsoft\Build\Framework\IEventSource3
{
    /**
     * Determines whether properties and items should be logged on instead of .
     * @return void
     */
    public function IncludeEvaluationPropertiesAndItems();

}
