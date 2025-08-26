<?php
declare(strict_types=1);

namespace System\IO;

/**
 * Stub generated from .NET type System.IO.Stream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Stream extends \System\MarshalByRefObject implements \System\IDisposable, \System\IAsyncDisposable
{
    /**
     * @var bool
     */
    public $CanRead;

    /**
     * @var bool
     */
    public $CanWrite;

    /**
     * @var bool
     */
    public $CanSeek;

    /**
     * @var bool
     */
    public $CanTimeout;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var int
     */
    public $Position;

    /**
     * @var int
     */
    public $ReadTimeout;

    /**
     * @var int
     */
    public $WriteTimeout;

    /**
     * @method void CopyTo(\System\IO\Stream $destination, int $bufferSize)
     * @method \System\Threading\Tasks\Task CopyToAsync(\System\IO\Stream $destination, int $bufferSize)
     * @method \System\Threading\Tasks\Task CopyToAsync(\System\IO\Stream $destination, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task CopyToAsync(\System\IO\Stream $destination, int $bufferSize, \System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task FlushAsync(\System\Threading\CancellationToken $cancellationToken)
     * @method \System\Threading\Tasks\Task WriteAsync(array $buffer, int $offset, int $count, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * @param \System\IO\Stream $destination
     * @return void
     */
    public function CopyTo($destination) {}

    /**
     * @param \System\IO\Stream $destination
     * @return \System\Threading\Tasks\Task
     */
    public function CopyToAsync($destination) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @return void
     */
    public function Flush() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function FlushAsync() {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @param \System\AsyncCallback $callback
     * @param \System\Object $state
     * @return \System\IAsyncResult
     */
    public function BeginRead($buffer, $offset, $count, $callback, $state) {}

    /**
     * @param \System\IAsyncResult $asyncResult
     * @return int
     */
    public function EndRead($asyncResult) {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @param \System\Threading\CancellationToken $cancellationToken
     * @return \System\Threading\Tasks\ValueTask
     */
    public function ReadExactlyAsync($buffer, $offset, $count, $cancellationToken = null) {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @param \System\AsyncCallback $callback
     * @param \System\Object $state
     * @return \System\IAsyncResult
     */
    public function BeginWrite($buffer, $offset, $count, $callback, $state) {}

    /**
     * @param \System\IAsyncResult $asyncResult
     * @return void
     */
    public function EndWrite($asyncResult) {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @return \System\Threading\Tasks\Task
     */
    public function WriteAsync($buffer, $offset, $count) {}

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
     * @return int
     */
    public function Read($buffer, $offset, $count) {}

    /**
     * @return int
     */
    public function ReadByte() {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @return void
     */
    public function ReadExactly($buffer, $offset, $count) {}

    /**
     * @param array $buffer
     * @param int $offset
     * @param int $count
     * @return void
     */
    public function Write($buffer, $offset, $count) {}

    /**
     * @param int $value
     * @return void
     */
    public function WriteByte($value) {}

    /**
     * @param \System\IO\Stream $stream
     * @return \System\IO\Stream
     */
    public static function Synchronized($stream) {}

}
