<?php
declare(strict_types=1);

namespace Avalonia\Remote\Protocol;

/**
 * Stub generated from .NET type Avalonia.Remote.Protocol.TransportConnectionWrapper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TransportConnectionWrapper implements \Avalonia\Remote\Protocol\IAvaloniaRemoteTransportConnection
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->OnMessage->add(callable $callback);
     */
    public $OnMessage;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->OnException->add(callable $callback);
     */
    public $OnException;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Object $data
     * @return \System\Threading\Tasks\Task
     */
    public function Send($data) {}

    /**
     * @return void
     */
    public function Start() {}

}
