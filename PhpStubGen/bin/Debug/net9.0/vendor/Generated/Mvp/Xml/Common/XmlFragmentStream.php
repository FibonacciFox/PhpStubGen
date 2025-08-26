<?php
declare(strict_types=1);

namespace Mvp\Xml\Common;

/**
 * Stub generated from .NET type Mvp.Xml.Common.XmlFragmentStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XmlFragmentStream extends \System\IO\Stream
{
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
     * @return void
     */
    public function Close() {}

    /**
     * @return void
     */
    public function Flush() {}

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
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @return int
     */
    public function Read($buffer, $offset, $count) {}

}
