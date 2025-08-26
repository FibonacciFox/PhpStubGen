<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.StdioFileStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class StdioFileStream extends \System\IO\Stream
{
    /**
     * @var \System\IntPtr
     */
    public $Handle;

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
     * @param \Mono\Unix\Native\FilePosition $pos
     * @return void
     */
    public function SaveFilePosition($pos) {}

    /**
     * @param \Mono\Unix\Native\FilePosition $pos
     * @return void
     */
    public function RestoreFilePosition($pos) {}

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
     * @return void
     */
    public function Rewind() {}

    /**
     * @param int $offset
     * @param \System\IO\SeekOrigin $origin
     * @return int
     */
    public function Seek($offset, $origin) {}

    /**
     * @param int $value
     * @return void
     */
    public function SetLength($value) {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @return void
     */
    public function Write($buffer, $offset, $count) {}

    /**
     * @return void
     */
    public function Close() {}

}
