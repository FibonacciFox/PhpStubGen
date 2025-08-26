<?php
declare(strict_types=1);

namespace System\IO\Pipelines;

/**
 * Stub generated from .NET type System.IO.Pipelines.ReadResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the result of a  call.
 */
class ReadResult extends \System\ValueType
{
    /**
     * @var bool
     * Gets a value that indicates whether the current  operation was canceled by .
     */
    public $IsCanceled;

    /**
     * @var bool
     * Gets a value that indicates whether the end of the data stream has been reached.
     */
    public $IsCompleted;

}
