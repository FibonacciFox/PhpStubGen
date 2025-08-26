<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.StreamPipeReaderOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of options for controlling the creation of the .
 */
class StreamPipeReaderOptions
{
    /**
     * @var int
     * Gets the minimum buffer size to use when renting memory from the .
     */
    public $BufferSize;

    /**
     * @var int
     * Gets the threshold of remaining bytes in the buffer before a new buffer is allocated.
     */
    public $MinimumReadSize;

    /**
     * @var bool
     * Gets the value that indicates if the underlying stream should be left open after the  completes.
     */
    public $LeaveOpen;

    /**
     * @var bool
     * Gets the value that indicates if reads with an empty buffer should be issued to the underlying stream, in order to wait for data to arrive before allocating memory.
     */
    public $UseZeroByteReads;

}
