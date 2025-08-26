<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.TargetFinishedEventHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Type of handler for TargetFinished events
 */
class TargetFinishedEventHandler extends \System\MulticastDelegate
{
    /**
     * @param \System\Object $sender
     * @param \Microsoft\Build\Framework\TargetFinishedEventArgs $e
     * @return void
     */
    public function Invoke($sender, $e) {}

    /**
     * @param \System\Object $sender
     * @param \Microsoft\Build\Framework\TargetFinishedEventArgs $e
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
