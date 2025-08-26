<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.PipeOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a set of  options.
 */
class PipeOptions
{
    /**
     * @var \System\IO\Pipelines\PipeOptions
     * Gets the default instance of .
     */
    public static $Default;

    /**
     * @var bool
     * Gets a value that determines if asynchronous callbacks and continuations should be executed on the  they were captured on. This takes precedence over the schedulers specified in  and .
     */
    public $UseSynchronizationContext;

    /**
     * @var int
     * Gets the number of bytes in the  when  starts blocking. A value of zero prevents  from ever blocking, effectively making the number of bytes in the  unlimited.
     */
    public $PauseWriterThreshold;

    /**
     * @var int
     * Gets the number of bytes in the  when  stops blocking.
     */
    public $ResumeWriterThreshold;

    /**
     * @var int
     * Gets the minimum size of the segment requested from the .
     */
    public $MinimumSegmentSize;

    /**
     * @var \System\IO\Pipelines\PipeScheduler
     * Gets the  used to execute  callbacks and async continuations.
     */
    public $WriterScheduler;

    /**
     * @var \System\IO\Pipelines\PipeScheduler
     * Gets the  used to execute  callbacks and async continuations.
     */
    public $ReaderScheduler;

}
