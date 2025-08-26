<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.SockaddrUn
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SockaddrUn extends \Mono\Unix\Native\Sockaddr
{
    /**
     * @var \Mono\Unix\Native\UnixAddressFamily
     */
    public $sun_family;

    /**
     * @var array
     */
    public $sun_path;

    /**
     * @var int
     */
    public $sun_path_len;

    /**
     * @var bool
     */
    public $IsLinuxAbstractNamespace;

    /**
     * @var string
     */
    public $Path;

    /**
     * @method bool Equals(\Mono\Unix\Native\SockaddrUn $value)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Mono\Unix\Native\SockaddrStorage $storage
     * @return \Mono\Unix\Native\SockaddrUn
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
