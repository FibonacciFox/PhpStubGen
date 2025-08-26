<?php
declare(strict_types=1);

namespace System\Configuration\Internal;

/**
 * Stub generated from .NET type System.Configuration.Internal.StreamChangeCallback
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a method for hosts to call when a monitored stream has changed.
 */
class StreamChangeCallback extends \System\MulticastDelegate
{
    /**
     * @param string $streamName
     * @return void
     */
    public function Invoke($streamName) {}

    /**
     * @param string $streamName
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($streamName, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
