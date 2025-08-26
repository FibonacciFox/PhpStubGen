<?php
declare(strict_types=1);

namespace FluentFTP\Helpers;

/**
 * Stub generated from .NET type FluentFTP.Helpers.RemotePaths
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension methods related to FTP tasks
 */
abstract class RemotePaths
{
    /**
     * @method string GetFtpPath(string $path, array $segments)
     */
    /**
     * Checks if this FTP path is a top level path
     * @param string $path
     * @return bool
     */
    public static function IsAbsolutePath($path) {}

    /**
     * Checks if the given path is a root directory or working directory path
     * @param string $ftppath
     * @return bool
     */
    public static function IsFtpRootDirectory($ftppath) {}

    /**
     * Converts the specified path into a valid FTP file system path. Replaces invalid back-slashes with valid forward-slashes. Replaces multiple slashes with single slashes. Removes the ending postfix slash if any.
     * @param string $path The file system path
     * @return string A path formatted for FTP
     */
    public static function GetFtpPath($path) {}

    /**
     * Gets the parent directory path (formatted for a FTP server)
     * @param string $path The path
     * @return string The parent directory path
     */
    public static function GetFtpDirectoryName($path) {}

    /**
     * Gets the file name and extension from the path. Supports paths with backslashes and forwardslashes.
     * @param string $path The full path to the file
     * @return string The file name
     */
    public static function GetFtpFileName($path) {}

    /**
     * Converts a Windows or Unix-style path into its segments for segment-wise processing
     * @param string $path
     * @return array
     */
    public static function GetPathSegments($path) {}

    /**
     * Get the full path of a given FTP Listing entry
     * @param \FluentFTP\FtpListItem $item
     * @param \FluentFTP\FtpClient $client
     * @param string $path
     * @return void
     */
    public static function CalculateFullFtpPath($item, $client, $path) {}

}
