<?php
declare(strict_types=1);

namespace Microsoft\Win32;

/**
 * Stub generated from .NET type Microsoft.Win32.SessionEndingEventHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the method that will handle the  event from the operating system.
 */
class SessionEndingEventHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $sender
     * @param \Microsoft\Win32\SessionEndingEventArgs $e
     * @return void
     */
    public function Invoke($sender, $e) {}

    /**
     * @param \System\Object $sender
     * @param \Microsoft\Win32\SessionEndingEventArgs $e
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($sender, $e, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
