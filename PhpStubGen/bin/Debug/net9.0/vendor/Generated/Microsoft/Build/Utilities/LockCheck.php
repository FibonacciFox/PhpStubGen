<?php
declare(strict_types=1);

namespace Microsoft\Build\Utilities;

/**
 * Stub generated from .NET type Microsoft.Build.Utilities.LockCheck
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This class implements checking what processes are locking a file on Windows. It uses the Restart Manager API to do this. Other platforms are skipped. Use the method  to get a message to inform the user which processes have a lock on a given file.
 */
abstract class LockCheck
{
    /**
     * Try to get a message to inform the user which processes have a lock on a given file. On Windows it uses the Restart Manager API.
     * @param string $filePath The path of the file to check.
     * @return string A message to inform the user which processes have a lock on the file if known,  otherwise. Always returns  on operating systems other than Windows.
     */
    public static function GetLockedFileMessage($filePath) {}

}
