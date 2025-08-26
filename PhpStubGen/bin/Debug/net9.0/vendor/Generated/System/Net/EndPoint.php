<?php
declare(strict_types=1);

namespace System\Net;

/**
 * Stub generated from .NET type System.Net.EndPoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class EndPoint
{
    /**
     * @var \System\Net\Sockets\AddressFamily
     */
    public $AddressFamily;

    /**
     * @return \System\Net\SocketAddress
     */
    public function Serialize() {}

    /**
     * @param \System\Net\SocketAddress $socketAddress
     * @return \System\Net\EndPoint
     */
    public function Create($socketAddress) {}

}
