<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.DispatcherOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DispatcherOperation
{
    /**
     * @var \Avalonia\Threading\DispatcherOperationStatus
     */
    public $Status;

    /**
     * @var \Avalonia\Threading\Dispatcher
     */
    public $Dispatcher;

    /**
     * @var \Avalonia\Threading\DispatcherPriority
     */
    public $Priority;

    /**
     * @var \Pchp\Core\ClrEvent
     * An event that is raised when the operation is aborted or canceled.
     * Use: $hook = $this->Aborted->add(callable $callback);
     */
    public $Aborted;

    /**
     * @var \Pchp\Core\ClrEvent
     * An event that is raised when the operation completes.
     * Use: $hook = $this->Completed->add(callable $callback);
     */
    public $Completed;

    /**
     * @method void Wait(\System\TimeSpan $timeout)
     */
    /**
     * @return bool
     */
    public function Abort() {}

    /**
     * Waits for this operation to complete.
     * @return void The status of the operation.  To obtain the return value of the invoked delegate, use the Result property.
     */
    public function Wait() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function GetTask() {}

    /**
     * Returns an awaiter for awaiting the completion of the operation.
     * @return \System\Runtime\CompilerServices\TaskAwaiter
     */
    public function GetAwaiter() {}

}
