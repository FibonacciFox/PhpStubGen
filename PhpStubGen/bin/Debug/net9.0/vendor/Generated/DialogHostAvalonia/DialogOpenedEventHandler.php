<?php
declare(strict_types=1);

namespace DialogHostAvalonia;

/**
 * Stub generated from .NET type DialogHostAvalonia.DialogOpenedEventHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DialogOpenedEventHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $sender
     * @param \DialogHostAvalonia\DialogOpenedEventArgs $eventArgs
     * @return void
     */
    public function Invoke($sender, $eventArgs) {}

    /**
     * @param \System\Object $sender
     * @param \DialogHostAvalonia\DialogOpenedEventArgs $eventArgs
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($sender, $eventArgs, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
