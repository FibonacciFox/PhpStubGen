<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IEventSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface defines the events raised by the build engine. Loggers use this interface to subscribe to the events they are interested in receiving.
 */
interface IEventSource
{
    /**
     * @property \Pchp\Core\ClrEvent $MessageRaised this event is raised to log a message
     * @property \Pchp\Core\ClrEvent $ErrorRaised this event is raised to log an error
     * @property \Pchp\Core\ClrEvent $WarningRaised this event is raised to log a warning
     * @property \Pchp\Core\ClrEvent $BuildStarted this event is raised to log the start of a build
     * @property \Pchp\Core\ClrEvent $BuildFinished this event is raised to log the end of a build
     * @property \Pchp\Core\ClrEvent $ProjectStarted this event is raised to log the start of a project build
     * @property \Pchp\Core\ClrEvent $ProjectFinished this event is raised to log the end of a project build
     * @property \Pchp\Core\ClrEvent $TargetStarted this event is raised to log the start of a target build
     * @property \Pchp\Core\ClrEvent $TargetFinished this event is raised to log the end of a target build
     * @property \Pchp\Core\ClrEvent $TaskStarted this event is raised to log the start of task execution
     * @property \Pchp\Core\ClrEvent $TaskFinished this event is raised to log the end of task execution
     * @property \Pchp\Core\ClrEvent $CustomEventRaised this event is raised to log custom events
     * @property \Pchp\Core\ClrEvent $StatusEventRaised this event is raised to log any build status event
     * @property \Pchp\Core\ClrEvent $AnyEventRaised this event is raised to log any build event.  These events do not include telemetry.  To receive telemetry, you must attach to the  event.
     */
}
