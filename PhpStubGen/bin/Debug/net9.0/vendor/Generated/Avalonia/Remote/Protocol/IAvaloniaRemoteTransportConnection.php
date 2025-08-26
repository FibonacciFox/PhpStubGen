<?php
declare(strict_types=1);

namespace Avalonia\Remote\Protocol;

/**
 * Stub generated from .NET type Avalonia.Remote.Protocol.IAvaloniaRemoteTransportConnection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IAvaloniaRemoteTransportConnection extends \System\IDisposable
{
    /**
     * @property \Pchp\Core\ClrEvent $OnMessage
     * @property \Pchp\Core\ClrEvent $OnException
     */
    /**
     * @param \System\Object $data
     * @return \System\Threading\Tasks\Task
     */
    public function Send($data);

    /**
     * @return void
     */
    public function Start();

}
