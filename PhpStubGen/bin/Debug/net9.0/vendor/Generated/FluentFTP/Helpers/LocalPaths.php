<?php
declare(strict_types=1);

namespace FluentFTP\Helpers;

/**
 * Stub generated from .NET type FluentFTP.Helpers.LocalPaths
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods related to FTP tasks
 */
abstract class LocalPaths
{
    /**
     * Returns true if the given path is a directory path.
     * @param string $localPath
     * @return bool
     */
    public static function IsLocalFolderPath($localPath) {}

    /**
     * Ensures the given directory exists.
     * @param string $localPath
     * @return bool
     */
    public static function EnsureDirectory($localPath) {}

    /**
     * Combine the given base path with the relative path
     * @param string $path
     * @param string $fileOrFolder
     * @return string
     */
    public static function CombineLocalPath($path, $fileOrFolder) {}

}
