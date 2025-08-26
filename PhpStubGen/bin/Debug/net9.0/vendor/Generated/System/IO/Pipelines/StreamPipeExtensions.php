<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.StreamPipeExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides extension methods for  that support read and write operations directly into pipes.
 */
abstract class StreamPipeExtensions
{
    /**
     * Asynchronously reads the bytes from the  and writes them to the specified , using a cancellation token.
     * @param \System\IO\Stream $source The stream from which the contents of the current stream will be copied.
     * @param \System\IO\Pipelines\PipeWriter $destination The writer to which the contents of the source stream will be copied.
     * @param \System\Threading\CancellationToken $cancellationToken The token to monitor for cancellation requests. The default value is .
     * @return \System\Threading\Tasks\Task A task that represents the asynchronous copy operation.
     */
    public static function CopyToAsync($source, $destination, $cancellationToken = null) {}

}
