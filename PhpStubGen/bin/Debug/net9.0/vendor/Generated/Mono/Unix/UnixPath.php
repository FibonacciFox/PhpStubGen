<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixPath
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixPath
{
    /**
     * @return array
     */
    public static function GetInvalidPathChars() {}

    /**
     * @param string $path1
     * @param array $paths
     * @return string
     */
    public static function Combine($path1, $paths) {}

    /**
     * @param string $path
     * @return string
     */
    public static function GetDirectoryName($path) {}

    /**
     * @param string $path
     * @return string
     */
    public static function GetFileName($path) {}

    /**
     * @param string $path
     * @return string
     */
    public static function GetFullPath($path) {}

    /**
     * @param string $path
     * @return string
     */
    public static function GetCanonicalPath($path) {}

    /**
     * @param string $path
     * @return string
     */
    public static function GetPathRoot($path) {}

    /**
     * @param string $path
     * @return string
     */
    public static function GetCompleteRealPath($path) {}

    /**
     * @param string $path
     * @return string
     */
    public static function GetRealPath($path) {}

    /**
     * @param string $path
     * @return string
     */
    public static function TryReadLink($path) {}

    /**
     * @param int $dirfd
     * @param string $path
     * @return string
     */
    public static function TryReadLinkAt($dirfd, $path) {}

    /**
     * @param string $path
     * @return string
     */
    public static function ReadLink($path) {}

    /**
     * @param int $dirfd
     * @param string $path
     * @return string
     */
    public static function ReadLinkAt($dirfd, $path) {}

    /**
     * @param string $path
     * @return bool
     */
    public static function IsPathRooted($path) {}

}
