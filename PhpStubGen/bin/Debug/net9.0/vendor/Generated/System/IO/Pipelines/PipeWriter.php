<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.PipeWriter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a class that provides a pipeline to which data can be written.
 */
abstract class PipeWriter
{
    /**
     * @var bool
     * Gets a value that indicates whether the current  supports reporting the count of unflushed bytes.
     */
    public $CanGetUnflushedBytes;

    /**
     * @var int
     * When overridden in a derived class, gets the count of unflushed bytes within the current writer.
     */
    public $UnflushedBytes;

    /**
     * Marks the  as being complete, meaning no more items will be written to it.
     * @param \System\Exception $exception Optional  indicating a failure that's causing the pipeline to complete.
     * @return void
     */
    public function Complete($exception = null) {}

    /**
     * Marks the current pipe writer instance as being complete, meaning no more data will be written to it.
     * @param \System\Exception $exception An optional exception that indicates the failure that caused the pipeline to complete.
     * @return \System\Threading\Tasks\ValueTask A value task that represents the asynchronous complete operation.
     */
    public function CompleteAsync($exception = null) {}

    /**
     * Cancels the pending  or  operation without causing the operation to throw and without completing the . If there is no pending operation, this cancels the next operation.
     * @return void
     */
    public function CancelPendingFlush() {}

    /**
     * Notifies the  that  bytes were written to the output  or . You must request a new buffer after calling  to continue writing more data; you cannot write to a previously acquired buffer.
     * @param int $bytes The number of bytes written to the  or .
     * @return void
     */
    public function Advance($bytes) {}

    /**
     * Returns a  representation of the .
     * @param bool $leaveOpen An optional flag that indicates whether disposing the returned  leaves  open () or completes  ().
     * @return \System\IO\Stream A stream that represents the .
     */
    public function AsStream($leaveOpen = null) {}

    /**
     * Creates a  wrapping the specified .
     * @param \System\IO\Stream $stream The stream that the pipe writer will wrap.
     * @param \System\IO\Pipelines\StreamPipeWriterOptions $writerOptions The options to configure the pipe writer.
     * @return \System\IO\Pipelines\PipeWriter A  that wraps the .
     */
    public static function Create($stream, $writerOptions = null) {}

}
