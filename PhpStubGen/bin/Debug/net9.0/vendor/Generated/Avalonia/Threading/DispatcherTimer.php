<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.DispatcherTimer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A timer that is integrated into the Dispatcher queues, and will be processed after a given amount of time at a specified priority.
 */
class DispatcherTimer
{
    /**
     * @var \Avalonia\Threading\Dispatcher
     * Gets the dispatcher this timer is associated with.
     */
    public $Dispatcher;

    /**
     * @var bool
     * Gets or sets whether the timer is running.
     */
    public $IsEnabled;

    /**
     * @var \System\TimeSpan
     * Gets or sets the time between timer ticks.
     */
    public $Interval;

    /**
     * @var \System\Object
     * Any data that the caller wants to pass along with the timer.
     */
    public $Tag;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the specified timer interval has elapsed and the timer is enabled.
     * Use: $hook = $this->Tick->add(callable $callback);
     */
    public $Tick;

    /**
     * Starts the timer.
     * @return void
     */
    public function Start() {}

    /**
     * Stops the timer.
     * @return void
     */
    public function Stop() {}

    /**
     * Runs a method once, after the specified interval.
     * @param \System\Action $action The method to call after the interval has elapsed.
     * @param \System\TimeSpan $interval The interval after which to call the method.
     * @param \Avalonia\Threading\DispatcherPriority $priority The priority to use.
     * @return \System\IDisposable An  used to cancel the timer.
     */
    public static function RunOnce($action, $interval, $priority = null) {}

}
