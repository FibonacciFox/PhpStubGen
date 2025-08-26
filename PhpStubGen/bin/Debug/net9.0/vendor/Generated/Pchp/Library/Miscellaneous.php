<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Miscellaneous
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Miscellaneous
{
    /**
     * Gets "zend" engine version compatible version string.
     * @return string
     */
    public static function zend_version() {}

    /**
     * Find out whether an extension is loaded.
     * @param string $extension_name The extension name.
     * @return bool Returns TRUE if the extension identified by name is loaded, FALSE otherwise.
     */
    public static function extension_loaded($extension_name) {}

    /**
     * Returns an array with names of all loaded native extensions.
     * @param bool $zend_extensions Only return Zend extensions.
     * @return \Pchp\Core\PhpArray
     */
    public static function get_loaded_extensions($zend_extensions = null) {}

    /**
     * Returns an array with names of the functions of a native extension.
     * @param string $extension_name Internal extension name (e.g. sockets).
     * @return \Pchp\Core\PhpArray The array of function names or null if the  is not loaded.
     */
    public static function get_extension_funcs($extension_name) {}

    /**
     * Returns an array of included file paths.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray The array of paths to included files (without duplicates).
     */
    public static function get_required_files($ctx) {}

    /**
     * Returns an array of included file paths.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray The array of paths to included files (without duplicates).
     */
    public static function get_included_files($ctx) {}

    /**
     * @return bool
     */
    public static function gc_enabled() {}

    /**
     * Forces collection of any existing garbage cycles.
     * @return void
     */
    public static function gc_collect_cycles() {}

    /**
     * Ignored.
     * @return void
     */
    public static function gc_enable() {}

    /**
     * Ignored.
     * @return void
     */
    public static function gc_disable() {}

    /**
     * Ignored.
     * @return int
     */
    public static function gc_mem_caches() {}

}
