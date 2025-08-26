<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.EventSourceExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper methods for  interface.
 */
abstract class EventSourceExtensions
{
    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\BuildMessageEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleMessageRaised($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\BuildErrorEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleErrorRaised($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\BuildWarningEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleWarningRaised($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\BuildStartedEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleBuildStarted($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\BuildFinishedEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleBuildFinished($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\ProjectStartedEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleProjectStarted($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\ProjectFinishedEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleProjectFinished($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\TargetStartedEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleTargetStarted($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\TargetFinishedEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleTargetFinished($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\TaskStartedEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleTaskStarted($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\TaskFinishedEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleTaskFinished($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\CustomBuildEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleCustomEventRaised($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\BuildStatusEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleStatusEventRaised($eventSource, $handler) {}

    /**
     * Helper method ensuring single deduplicated subscription to the  event.
     * @param \Microsoft\Build\Framework\IEventSource $eventSource
     * @param \Microsoft\Build\Framework\AnyEventHandler $handler Handler to the event. If this handler is already subscribed, single subscription will be ensured.
     * @return void
     */
    public static function HandleAnyEventRaised($eventSource, $handler) {}

}
