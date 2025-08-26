<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.SockaddrIn6
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SockaddrIn6 extends \Mono\Unix\Native\Sockaddr
{
    /**
     * @var \Mono\Unix\Native\UnixAddressFamily
     */
    public $sin6_family;

    /**
     * @method bool Equals(\Mono\Unix\Native\SockaddrIn6 $value)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Mono\Unix\Native\SockaddrStorage $storage
     * @return \Mono\Unix\Native\SockaddrIn6
     */
    public static function FromSockaddrStorage($storage) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
