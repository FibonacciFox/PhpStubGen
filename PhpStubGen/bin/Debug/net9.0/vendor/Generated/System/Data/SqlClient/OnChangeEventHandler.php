<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.OnChangeEventHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Handles the  event that is fired when a notification is received for any of the commands associated with a  object.
 */
class OnChangeEventHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $sender
     * @param \System\Data\SqlClient\SqlNotificationEventArgs $e
     * @return void
     */
    public function Invoke($sender, $e) {}

    /**
     * @param \System\Object $sender
     * @param \System\Data\SqlClient\SqlNotificationEventArgs $e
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
