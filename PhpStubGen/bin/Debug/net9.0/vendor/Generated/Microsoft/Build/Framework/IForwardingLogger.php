<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IForwardingLogger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface extends the ILogger interface to provide a property which can be used to forward events to a logger running in a different process. It can also be used to create filtering loggers.
 */
interface IForwardingLogger extends \Microsoft\Build\Framework\INodeLogger
{
    /**
     * @property \Microsoft\Build\Framework\IEventRedirector $BuildEventRedirector This property is set by the build engine to allow a node loggers to forward messages to the central logger
     * @property int $NodeId This property is set by the build engine or node to inform the forwarding logger which node it is running on
     */
}
