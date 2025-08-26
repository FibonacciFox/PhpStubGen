<?php
declare(strict_types=1);

namespace ComponentAce\Compression\Libs\zlib;

/**
 * Stub generated from .NET type ComponentAce.Compression.Libs.zlib.ZOutputStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ZOutputStream extends \System\IO\Stream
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
     * @var bool
     */
    public $CanRead;

    /**
     * @var bool
     */
    public $CanSeek;

    /**
     * @var bool
     */
    public $CanWrite;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var int
     */
    public $Position;

    /**
     * @method void WriteByte(int $b)
     */
    /**
     * @param int $b
     * @return void
     */
    public function WriteByte($b) {}

    /**
     * @param array $b1
     * @param int $off
     * @param int $len
     * @return void
     */
    public function Write($b1, $off, $len) {}

    /**
     * @return void
     */
    public function finish() {}

    /**
     * @return void
     */
    public function end() {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @return int
     */
    public function Read($buffer, $offset, $count) {}

    /**
     * @param int $value
     * @return void
     */
    public function SetLength($value) {}

    /**
     * @param int $offset
     * @param \System\IO\SeekOrigin $origin
     * @return int
     */
    public function Seek($offset, $origin) {}

}
