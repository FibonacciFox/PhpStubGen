<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.ILogger
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface defines a "logger" in the build system. A logger subscribes to build system events. All logger classes must implement this interface to be recognized by the build engine.
 */
interface ILogger
{
    /**
     * @property \Microsoft\Build\Framework\LoggerVerbosity $Verbosity The verbosity level directs the amount of detail that appears in a logger's event log. Though this is only a recommendation based on user preferences, and a logger is free to choose the exact events it logs, it is still important that the guidelines for each level be followed, for a good user experience.
     * @property string $Parameters This property holds the user-specified parameters to the logger. If parameters are not provided, a logger should revert to defaults. If a logger does not take parameters, it can ignore this property.
     */
    /**
     * Called by the build engine to allow loggers to subscribe to the events they desire.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource The events available to loggers.
     * @return void
     */
    public function Initialize($eventSource);

    /**
     * Called by the build engine to allow loggers to release any resources they may have allocated at initialization time, or during the build.
     * @return void
     */
    public function Shutdown();

}
