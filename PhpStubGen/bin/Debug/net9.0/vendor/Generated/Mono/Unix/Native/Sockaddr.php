<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.Sockaddr
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Sockaddr
{
    /**
     * @var \Mono\Unix\Native\UnixAddressFamily
     */
    public $sa_family;

    /**
     * @return \Mono\Unix\Native\SockaddrStorage
     */
    public function ToSockaddrStorage() {}

    /**
     * @param \Mono\Unix\Native\SockaddrStorage $storage
     * @return \Mono\Unix\Native\Sockaddr
     */
    public static function FromSockaddrStorage($storage) {}

}
