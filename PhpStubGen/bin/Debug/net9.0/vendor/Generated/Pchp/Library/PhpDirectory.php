<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpDirectory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Gives access to the directory manipulation and itereation.
 */
abstract class PhpDirectory
{
    /**
     * @method string readdir(\Pchp\Core\PhpResource $dirHandle)
     * @method void rewinddir(\Pchp\Core\PhpResource $dirHandle)
     * @method void closedir(\Pchp\Core\PhpResource $dirHandle)
     */
    /**
     * Gets the virtual working directory of the current script.
     * @param \Pchp\Core\Context $ctx
     * @return string Absolute path to the current directory.
     */
    public static function getcwd($ctx) {}

    /**
     * Changes the virtual working directory for the current script.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $directory Absolute or relative path to the new working directory.
     * @return bool Returns true on success or false on failure.
     */
    public static function chdir($ctx, $directory) {}

    /**
     * Changes the root directory of the current process to . Not supported.
     * @param string $directory The new value of the root directory.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function chroot($directory) {}

    /**
     * Returns an object encapsulating the directory listing mechanism on a given .
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $directory The path to open for listing.
     * @return \Pchp\Library\Directory An instance of .
     */
    public static function dir($ctx, $directory) {}

    /**
     * Returns a directory handle to be used in subsequent readdir(), rewinddir() and closedir() calls.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $directory The path of the directory to be listed.
     * @return \Pchp\Core\PhpResource A  resource containing the listing.
     */
    public static function opendir($ctx, $directory) {}

    /**
     * Reads an entry from a directory handle. Uses last handle opened by opendir.
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public static function readdir($ctx) {}

    /**
     * Rewinds a directory handle. Uses last handle opened by opendir.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function rewinddir($ctx) {}

    /**
     * Closes a directory handle. Uses last handle opened by opendir.
     * @param \Pchp\Core\Context $ctx
     * @return void
     */
    public static function closedir($ctx) {}

    /**
     * Lists files and directories inside the specified path.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $directory The directory to be listed.
     * @param \Pchp\Library\PhpDirectory\ScanDirSortOrder $sorting_order By default, the listing is sorted in ascending alphabetical order. If the optional sorting_order is used (set to 1), then sort order is alphabetical in descending order.
     * @return \Pchp\Core\PhpArray A  of filenames or false in case of failure.
     */
    public static function scandir($ctx, $directory, $sorting_order = null) {}

    /**
     * Makes a directory or a branch of directories using the specified wrapper.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $pathname The path to create.
     * @param int $mode A combination of .
     * @param bool $recursive Create recursively.
     * @param \Pchp\Core\PhpResource $context Stream context, can be null to use default context.
     * @return bool true if successful, false otherwise.
     */
    public static function mkdir($ctx, $pathname, $mode = null, $recursive = null, $context = null) {}

    /**
     * Removes a directory.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $dirname
     * @param \Pchp\Library\Streams\StreamContext $context Stream context. Can be null to use default context.
     * @return bool true if successful, false otherwise.
     */
    public static function rmdir($ctx, $dirname, $context = null) {}

}
