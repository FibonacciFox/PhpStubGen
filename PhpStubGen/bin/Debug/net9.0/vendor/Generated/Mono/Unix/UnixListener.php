<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixListener
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixListener extends \System\MarshalByRefObject implements \System\IDisposable
{
    /**
     * @var \System\Net\EndPoint
     */
    public $LocalEndpoint;

    /**
     * @method void Start(int $backlog)
     */
    /**
     * @return \System\Net\Sockets\Socket
     */
    public function AcceptSocket() {}

    /**
     * @return \Mono\Unix\UnixClient
     */
    public function AcceptUnixClient() {}

    /**
     * @return bool
     */
    public function Pending() {}

    /**
     * @return void
     */
    public function Start() {}

    /**
     * @return void
     */
    public function Stop() {}

    /**
     * @return void
     */
    public function Dispose() {}

}
