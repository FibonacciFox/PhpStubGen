<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.LogEventSource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides logging of errors into system events log.
 */
class LogEventSource extends \System\Diagnostics\Tracing\EventSource
{
    /**
     * Logs user's error message.
     * @param string $message
     * @return void
     */
    public function ErrorLog($message) {}

    /**
     * Logs non-fatal error.
     * @param string $message
     * @return void
     */
    public function HandleWarning($message) {}

    /**
     * Logs fatal error.
     * @param string $message
     * @return void
     */
    public function HandleFatal($message) {}

}
