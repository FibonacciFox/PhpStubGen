<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.PipeReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a class that provides access to a read side of pipe.
 */
abstract class PipeReader
{
    /**
     * @method void AdvanceTo(\System\SequencePosition $consumed, \System\SequencePosition $examined)
     * @method \System\Threading\Tasks\Task CopyToAsync(\System\IO\Stream $destination, \System\Threading\CancellationToken $cancellationToken)
     */
    /**
     * Moves forward the pipeline's read cursor to after the consumed data, marking the data as processed.
     * @param \System\SequencePosition $consumed Marks the extent of the data that has been successfully processed.
     * @return void
     */
    public function AdvanceTo($consumed) {}

    /**
     * Returns a  representation of the .
     * @param bool $leaveOpen An optional flag that indicates whether disposing the returned  leaves  open () or completes  ().
     * @return \System\IO\Stream A stream that represents the .
     */
    public function AsStream($leaveOpen = null) {}

    /**
     * Cancels the pending  operation without causing it to throw and without completing the . If there is no pending operation, this cancels the next operation.
     * @return void
     */
    public function CancelPendingRead() {}

    /**
     * Signals to the producer that the consumer is done reading.
     * @param \System\Exception $exception Optional  indicating a failure that's causing the pipeline to complete.
     * @return void
     */
    public function Complete($exception = null) {}

    /**
     * Marks the current pipe reader instance as being complete, meaning no more data will be read from it.
     * @param \System\Exception $exception An optional exception that indicates the failure that caused the reader to complete.
     * @return \System\Threading\Tasks\ValueTask A value task that represents the asynchronous complete operation.
     */
    public function CompleteAsync($exception = null) {}

    /**
     * Creates a  wrapping the specified .
     * @param \System\IO\Stream $stream The stream that the pipe reader will wrap.
     * @param \System\IO\Pipelines\StreamPipeReaderOptions $readerOptions The options to configure the pipe reader.
     * @return \System\IO\Pipelines\PipeReader A  that wraps the .
     */
    public static function Create($stream, $readerOptions = null) {}

    /**
     * Asynchronously reads the bytes from the  and writes them to the specified , using a specified buffer size and cancellation token.
     * @param \System\IO\Pipelines\PipeWriter $destination The pipe writer to which the contents of the current stream will be copied.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A task that represents the asynchronous copy operation.
     */
    public function CopyToAsync($destination, $cancellationToken = null) {}

}
