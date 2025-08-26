<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.INodeLogger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface defines a logger that will receive information about number of logical execution nodes that will be executing the build requests and producing the build events.
 */
interface INodeLogger extends \Microsoft\Build\Framework\ILogger
{
    /**
     * Initializes the current  instance.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param int $nodeCount
     * @return void
     */
    public function Initialize($eventSource, $nodeCount);

}
