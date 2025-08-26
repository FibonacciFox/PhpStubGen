<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpException.ThrowHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles a generic PHP error.
 */
class ThrowHandler extends \System\MulticastDelegate
{
    /**
     * @param \Pchp\Core\PhpError $error
     * @param string $message
     * @return void
     */
    public function Invoke($error, $message) {}

    /**
     * @param \Pchp\Core\PhpError $error
     * @param string $message
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($error, $message, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
