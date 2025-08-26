<?php
declare(strict_types=1);

namespace Pchp\Library\Phar;

/**
 * Stub generated from .NET type Pchp.Library.Phar.Phar
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A high-level interface to accessing and creating phar archives.
 */
class Phar implements \Pchp\Library\Spl\Countable, \ArrayAccess
{
    /**
     * @param string $filename
     * @param int $flags
     * @param string $alias
     * @return void
     */
    public function __construct($filename, $flags = null, $alias = null) {}

    /**
     * @return int
     */
    public function count() {}

    /**
     * @param \Pchp\Core\PhpValue $entry
     * @return bool
     */
    public function offsetExists($entry) {}

    /**
     * @param \Pchp\Core\PhpValue $entry
     * @return \Pchp\Core\PhpValue
     */
    public function offsetGet($entry) {}

    /**
     * @param \Pchp\Core\PhpValue $entry
     * @param \Pchp\Core\PhpValue $value
     * @return void
     */
    public function offsetSet($entry, $value) {}

    /**
     * @param \Pchp\Core\PhpValue $entry
     * @return void
     */
    public function offsetUnset($entry) {}

    /**
     * Reads the currently executed file (a phar) and registers its manifest.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param \System\RuntimeTypeHandle $self Current script.
     * @param string $alias The alias that can be used in phar:// URLs to refer to this archive, rather than its full path.
     * @param int $offset Unused.
     * @return bool Always true.
     */
    public static function mapPhar($ctx, $self, $alias = null, $offset = null) {}

    /**
     * @param bool $retphar
     * @return string
     */
    public static function running($retphar = null) {}

    /**
     * Return the API version of the phar file format that will be used when creating phars. The Phar extension supports reading API version 1.0.0 or newer. API version 1.1.0 is required for SHA-256 and SHA-512 hash, and API version 1.1.1 is required to store empty directories.
     * @return string
     */
    public static function apiVersion() {}

    /**
     * Returns whether phar extension supports writing and creating phars.
     * @return bool
     */
    public static function canWrite() {}

    /**
     * @param string $filename
     * @param string $alias
     * @return bool
     */
    public static function loadPhar($filename, $alias = null) {}

    /**
     * @param string $inphar
     * @param string $externalfile
     * @return void
     */
    public static function mount($inphar, $externalfile) {}

    /**
     * @param \Pchp\Core\PhpArray $munglist
     * @return void
     */
    public static function mungServer($munglist) {}

    /**
     * @param string $archive
     * @return bool
     */
    public static function unlinkArchive($archive) {}

    /**
     * @param string $alias
     * @param string $index
     * @param string $f404
     * @param \Pchp\Core\PhpArray $mimetypes
     * @param \Pchp\Core\IPhpCallable $rewrites
     * @return bool
     */
    public static function webPhar($alias = null, $index = null, $f404 = null, $mimetypes = null, $rewrites = null) {}

}
