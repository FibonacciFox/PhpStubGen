<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.FlushResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Result returned by  call.
 */
class FlushResult extends \System\ValueType
{
    /**
     * @var bool
     * Gets a value that indicates whether the current  operation was canceled by .
     */
    public $IsCanceled;

    /**
     * @var bool
     * Gets a value that indicates the reader is no longer reading data written to the .
     */
    public $IsCompleted;

}
