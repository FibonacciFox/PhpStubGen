<?php
declare(strict_types=1);

namespace FluentFTP\Exceptions;

/**
 * Stub generated from .NET type FluentFTP.Exceptions.IOExceptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods related to FTP tasks
 */
abstract class IOExceptions
{
    /**
     * Check if operation can resume after .
     * @param \System\IO\IOException $exception Received exception.
     * @return bool Result of checking.
     */
    public static function IsResumeAllowed($exception) {}

}
