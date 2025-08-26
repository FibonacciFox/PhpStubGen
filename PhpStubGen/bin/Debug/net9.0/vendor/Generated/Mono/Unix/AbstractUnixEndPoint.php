<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.AbstractUnixEndPoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AbstractUnixEndPoint extends \System\Net\EndPoint
{
    /**
     * @var string
     */
    public $Path;

    /**
     * @var \System\Net\Sockets\AddressFamily
     */
    public $AddressFamily;

    /**
     * @param \System\Net\SocketAddress $socketAddress
     * @return \System\Net\EndPoint
     */
    public function Create($socketAddress) {}

    /**
     * @return \System\Net\SocketAddress
     */
    public function Serialize() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $o
     * @return bool
     */
    public function Equals($o) {}

}
