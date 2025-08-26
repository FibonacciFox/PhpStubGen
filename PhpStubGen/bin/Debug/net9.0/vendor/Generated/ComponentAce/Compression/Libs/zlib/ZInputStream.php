<?php
declare(strict_types=1);

namespace ComponentAce\Compression\Libs\zlib;

/**
 * Stub generated from .NET type ComponentAce.Compression.Libs.zlib.ZInputStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ZInputStream extends \System\IO\BinaryReader
{
    /**
     * @var int
     */
    public $FlushMode;

    /**
     * @var int
     * Returns the total number of bytes input so far.
     */
    public $TotalIn;

    /**
     * @var int
     * Returns the total number of bytes output so far.
     */
    public $TotalOut;

    /**
     * @return int
     */
    public function Read() {}

    /**
     * @param array $b
     * @param int $off
     * @param int $len
     * @return int
     */
    public function read($b, $off, $len) {}

    /**
     * @param int $n
     * @return int
     */
    public function skip($n) {}

}
