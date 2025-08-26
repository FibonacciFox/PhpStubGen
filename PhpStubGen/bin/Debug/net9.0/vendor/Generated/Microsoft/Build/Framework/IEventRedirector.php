<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IEventRedirector
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface is used to forward events to another loggers
 */
interface IEventRedirector
{
    /**
     * This method is called by the node loggers to forward the events to central logger
     * @param \Microsoft\Build\Framework\BuildEventArgs $buildEvent
     * @return void
     */
    public function ForwardEvent($buildEvent);

}
