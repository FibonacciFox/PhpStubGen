<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixClient
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixClient extends \System\MarshalByRefObject implements \System\IDisposable
{
    /**
     * @var \System\Net\Sockets\Socket
     */
    public $Client;

    /**
     * @var \Mono\Unix\PeerCred
     */
    public $PeerCredential;

    /**
     * @var \System\Net\Sockets\LingerOption
     */
    public $LingerState;

    /**
     * @var int
     */
    public $ReceiveBufferSize;

    /**
     * @var int
     */
    public $ReceiveTimeout;

    /**
     * @var int
     */
    public $SendBufferSize;

    /**
     * @var int
     */
    public $SendTimeout;

    /**
     * @method void Connect(string $path)
     */
    /**
     * @return void
     */
    public function Close() {}

    /**
     * @param \Mono\Unix\UnixEndPoint $remoteEndPoint
     * @return void
     */
    public function Connect($remoteEndPoint) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \System\Net\Sockets\NetworkStream
     */
    public function GetStream() {}

}
