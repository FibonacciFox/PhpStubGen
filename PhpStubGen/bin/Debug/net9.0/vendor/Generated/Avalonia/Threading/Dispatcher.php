<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.Dispatcher
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides services for managing work items on a thread.
 */
class Dispatcher implements \Avalonia\Threading\IDispatcher
{
    /**
     * @var \Avalonia\Threading\Dispatcher
     */
    public static $UIThread;

    /**
     * @var bool
     */
    public $SupportsRunLoops;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a thread exception is thrown and uncaught during execution of a delegate by way of  or .
     * Use: $hook = $this->UnhandledException->add(callable $callback);
     */
    public $UnhandledException;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a thread exception is thrown and uncaught during execution of a delegate by way of  or  when in the filter stage.
     * Use: $hook = $this->UnhandledExceptionFilter->add(callable $callback);
     */
    public $UnhandledExceptionFilter;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the dispatcher is shutting down.
     * Use: $hook = $this->ShutdownStarted->add(callable $callback);
     */
    public $ShutdownStarted;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the dispatcher is shut down.
     * Use: $hook = $this->ShutdownFinished->add(callable $callback);
     */
    public $ShutdownFinished;

    /**
     * @method void Invoke(\System\Action $callback, \Avalonia\Threading\DispatcherPriority $priority)
     * @method void Invoke(\System\Action $callback, \Avalonia\Threading\DispatcherPriority $priority, \System\Threading\CancellationToken $cancellationToken)
     * @method void Invoke(\System\Action $callback, \Avalonia\Threading\DispatcherPriority $priority, \System\Threading\CancellationToken $cancellationToken, \System\TimeSpan $timeout)
     * @method \Avalonia\Threading\DispatcherOperation InvokeAsync(\System\Action $callback, \Avalonia\Threading\DispatcherPriority $priority)
     * @method \Avalonia\Threading\DispatcherOperation InvokeAsync(\System\Action $callback, \Avalonia\Threading\DispatcherPriority $priority, \System\Threading\CancellationToken $cancellationToken)
     * @method void Post(\System\Threading\SendOrPostCallback $action, \System\Object $arg, \Avalonia\Threading\DispatcherPriority $priority)
     */
    /**
     * Checks that the current thread is the UI thread.
     * @return bool
     */
    public function CheckAccess() {}

    /**
     * Checks that the current thread is the UI thread and throws if not.
     * @return void
     */
    public function VerifyAccess() {}

    /**
     * Executes the specified Action synchronously on the thread that the Dispatcher was created on.
     * @param \System\Action $callback An Action delegate to invoke through the dispatcher.
     * @return void
     */
    public function Invoke($callback) {}

    /**
     * Executes the specified Action asynchronously on the thread that the Dispatcher was created on.
     * @param \System\Action $callback An Action delegate to invoke through the dispatcher.
     * @return \Avalonia\Threading\DispatcherOperation An operation representing the queued delegate to be invoked.
     */
    public function InvokeAsync($callback) {}

    /**
     * @param \System\Action $action
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @return void
     */
    public function Post($action, $priority = null) {}

    /**
     * Returns a task awaitable that would invoke continuation on specified dispatcher priority
     * @param \System\Threading\Tasks\Task $task
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @return \Avalonia\Threading\DispatcherPriorityAwaitable
     */
    public function AwaitWithPriority($task, $priority) {}

    /**
     * Push an execution frame.
     * @param \Avalonia\Threading\DispatcherFrame $frame The frame for the dispatcher to process.
     * @return void
     */
    public function PushFrame($frame) {}

    /**
     * Runs the dispatcher's main loop.
     * @param \System\Threading\CancellationToken $cancellationToken A cancellation token used to exit the main loop.
     * @return void
     */
    public function MainLoop($cancellationToken) {}

    /**
     * Requests that all nested frames exit.
     * @return void
     */
    public function ExitAllFrames() {}

    /**
     * Begins the process of shutting down the dispatcher.
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @return void
     */
    public function BeginInvokeShutdown($priority) {}

    /**
     * Initiates the shutdown process of the Dispatcher synchronously.
     * @return void
     */
    public function InvokeShutdown() {}

    /**
     * Disable the event processing of the dispatcher.
     * @return \Avalonia\Threading\Dispatcher\DispatcherProcessingDisabled
     */
    public function DisableProcessing() {}

    /**
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @return bool
     */
    public function HasJobsWithPriority($priority) {}

}
