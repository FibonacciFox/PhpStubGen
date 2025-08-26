<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlInfoMessageEventHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the event handler for .
 */
class MySqlInfoMessageEventHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $sender
     * @param \MySqlConnector\MySqlInfoMessageEventArgs $args
     * @return void
     */
    public function Invoke($sender, $args) {}

    /**
     * @param \System\Object $sender
     * @param \MySqlConnector\MySqlInfoMessageEventArgs $args
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($sender, $args, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
