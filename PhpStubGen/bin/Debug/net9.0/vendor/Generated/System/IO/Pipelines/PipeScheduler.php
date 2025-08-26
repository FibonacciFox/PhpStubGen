<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.PipeScheduler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstraction for running  and  callbacks and continuations.
 */
abstract class PipeScheduler
{
    /**
     * @var \System\IO\Pipelines\PipeScheduler
     * The  implementation that queues callbacks to the thread pool.
     */
    public static $ThreadPool;

    /**
     * @var \System\IO\Pipelines\PipeScheduler
     * The  implementation that runs callbacks inline.
     */
    public static $Inline;

}
