<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.StreamPipeWriterOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of options for controlling the creation of the .
 */
class StreamPipeWriterOptions
{
    /**
     * @var int
     * Gets the minimum buffer size to use when renting memory from the .
     */
    public $MinimumBufferSize;

    /**
     * @var bool
     * Gets the value that indicates if the underlying stream should be left open after the  completes.
     */
    public $LeaveOpen;

}
