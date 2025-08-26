<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.UnixFile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Unix-specific PHP functions. Not supported. Implementations may be empty.
 */
abstract class UnixFile
{
    /**
     * Changes a group. Not supported.
     * @param string $path Path to the file to change group.
     * @param \System\Object $group A  or identifier of the target group.
     * @return bool Always false.
     */
    public static function chgrp($path, $group) {}

    /**
     * Changes file permissions.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $path Path to the file to change group.
     * @param int $mode New file permissions (see remarks).
     * @return bool true on success, false on failure.
     */
    public static function chmod($ctx, $path, $mode) {}

    /**
     * Attempts to change the owner of the  to .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $filename Path to the file to change owner.
     * @param \Pchp\Core\PhpValue $user A  or  identifier of the target group.
     * @return bool Whether the function succeeded.
     */
    public static function chown($ctx, $filename, $user) {}

    /**
     * Unix-specific function. Not supported.
     * @param int $mask
     * @return int
     */
    public static function umask($mask = null) {}

    /**
     * Unix-specific function. Not supported.
     * @param string $target
     * @param string $link
     * @return bool
     */
    public static function link($target, $link) {}

    /**
     * Unix-specific function. Not supported.
     * @param string $target
     * @param string $link
     * @return bool
     */
    public static function symlink($target, $link) {}

    /**
     * Unix-specific function. Not supported.
     * @param string $path
     * @return string
     */
    public static function readlink($path) {}

    /**
     * Unix-specific function. Not supported.
     * @param string $path
     * @return int
     */
    public static function linkinfo($path) {}

}
