<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixIOException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixIOException extends \System\IO\IOException
{
    /**
     * @var int
     */
    public $NativeErrorCode;

    /**
     * @var \Mono\Unix\Native\Errno
     */
    public $ErrorCode;

}
