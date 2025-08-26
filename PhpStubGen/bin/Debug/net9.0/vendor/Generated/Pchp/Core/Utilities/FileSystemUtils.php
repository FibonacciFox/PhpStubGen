<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.FileSystemUtils
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * File system utilities.
 */
abstract class FileSystemUtils
{
    /**
     * Returns the given URL without the username/password information.
     * @param string $url The URL to modify.
     * @return string The given URL with the username:password section replaced by "...".
     */
    public static function StripPassword($url) {}

    /**
     * Wrapper-safe method of getting the schema portion from an URL.
     * @param string $path A  containing an URL or a local filesystem path.
     * @return string The schema portion of the given  or "file" for a local filesystem path.
     */
    public static function GetScheme($path) {}

    /**
     * Concatenates a scheme with the given absolute path if necessary.
     * @param string $absolutePath Absolute path.
     * @return string The given url or absolute path preceded by a file://.
     */
    public static function GetUrl($absolutePath) {}

    /**
     * Returns the given filesystem url without the scheme.
     * @param string $path A path or url of a local filesystem file.
     * @return string The filesystem path or null if the  is not a local file.
     */
    public static function GetFilename($path) {}

    /**
     * Check if the given path is a remote url.
     * @param string $url The path to test.
     * @return bool true if it's a fully qualified name of a remote resource.
     */
    public static function IsRemoteFile($url) {}

    /**
     * Check if the given path is a path to a local file.
     * @param string $url The path to test.
     * @return bool true if it's not a fully qualified name of a remote resource.
     */
    public static function IsLocalFile($url) {}

    /**
     * Merges the path with the current working directory to get a canonicalized absolute pathname representing the same path (local files only). If the provided is absolute (rooted local path or an URL) it is returned unchanged.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path An absolute or relative path to a directory or an URL.
     * @return string Canonicalized absolute path in case of a local directory or the original in case of an URL.
     */
    public static function AbsolutePath($ctx, $path) {}

}
