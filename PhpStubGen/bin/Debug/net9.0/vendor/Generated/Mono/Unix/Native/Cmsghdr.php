<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.Cmsghdr
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Cmsghdr extends \System\ValueType
{
    /**
     * @var int
     */
    public static $Size;

    /**
     * @param \Mono\Unix\Native\Msghdr $msgh
     * @param int $cmsg
     * @return \Mono\Unix\Native\Cmsghdr
     */
    public static function ReadFromBuffer($msgh, $cmsg) {}

    /**
     * @param \Mono\Unix\Native\Msghdr $msgh
     * @param int $cmsg
     * @return void
     */
    public function WriteToBuffer($msgh, $cmsg) {}

}
