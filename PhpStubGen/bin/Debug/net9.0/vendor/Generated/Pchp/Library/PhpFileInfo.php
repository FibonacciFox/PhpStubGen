<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpFileInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpFileInfo
{
    /**
     * Create a new fileinfo resource. Alias of new finfo.
     * @param \Pchp\Core\Context $ctx
     * @param int $options
     * @param string $magic_file
     * @return \Pchp\Core\PhpResource
     */
    public static function finfo_open($ctx, $options = null, $magic_file = null) {}

    /**
     * Close fileinfo resource
     * @param \Pchp\Core\PhpResource $finfo
     * @return bool
     */
    public static function finfo_close($finfo) {}

    /**
     * Return information about a string buffer.
     * @param \Pchp\Core\PhpResource $finfo
     * @param array $string
     * @param int $options
     * @param \Pchp\Core\PhpResource $context
     * @return string
     */
    public static function finfo_buffer($finfo, $string = null, $options = null, $context = null) {}

    /**
     * Return information about a file.
     * @param \Pchp\Core\PhpResource $finfo
     * @param string $filename
     * @param int $options
     * @param \Pchp\Core\PhpResource $context
     * @return string
     */
    public static function finfo_file($finfo, $filename = null, $options = null, $context = null) {}

    /**
     * Set configuration options.
     * @param \Pchp\Core\PhpResource $finfo
     * @param int $options
     * @return bool
     */
    public static function finfo_set_flags($finfo, $options) {}

    /**
     * Detect MIME Content-type for a file.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @return string
     */
    public static function mime_content_type($ctx, $filename) {}

}
