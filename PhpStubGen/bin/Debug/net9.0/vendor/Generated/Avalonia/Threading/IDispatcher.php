<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.IDispatcher
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Dispatches jobs to a thread.
 */
interface IDispatcher
{
    /**
     * Determines whether the calling thread is the thread associated with this .
     * @return bool True if he calling thread is the thread associated with the dispatched, otherwise false.
     */
    public function CheckAccess();

    /**
     * Throws an exception if the calling thread is not the thread associated with this .
     * @return void
     */
    public function VerifyAccess();

    /**
     * Posts an action that will be invoked on the dispatcher thread.
     * @param \System\Action $action The method.
     * @param \Avalonia\Threading\DispatcherPriority $priority The priority with which to invoke the method.
     * @return void
     */
    public function Post($action, $priority = null);

}
