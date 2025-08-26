<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.SockaddrStorage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SockaddrStorage extends \Mono\Unix\Native\Sockaddr
{
    /**
     * @var array
     */
    public $data;

    /**
     * @var int
     */
    public $data_len;

    /**
     * @method bool Equals(\Mono\Unix\Native\SockaddrStorage $value)
     */
    /**
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return void
     */
    public function SetTo($address) {}

    /**
     * @param \Mono\Unix\Native\Sockaddr $address
     * @return void
     */
    public function CopyTo($address) {}

    /**
     * @return string
     */
    public function ToString() {}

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
