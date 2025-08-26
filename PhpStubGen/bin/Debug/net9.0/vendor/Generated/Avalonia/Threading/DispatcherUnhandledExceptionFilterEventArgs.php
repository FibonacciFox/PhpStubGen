<?php
declare(strict_types=1);

namespace Avalonia\Threading;

/**
 * Stub generated from .NET type Avalonia.Threading.DispatcherUnhandledExceptionFilterEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the method that will handle the  event.
 */
class DispatcherUnhandledExceptionFilterEventArgs extends \Avalonia\Threading\DispatcherEventArgs
{
    /**
     * @var \System\Exception
     * Gets the exception that was raised when executing code by way of the dispatcher.
     */
    public $Exception;

    /**
     * @var bool
     * Gets or sets whether the exception should be caught and the event handlers called..
     */
    public $RequestCatch;

}
