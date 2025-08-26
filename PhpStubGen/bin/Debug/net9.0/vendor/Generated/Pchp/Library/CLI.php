<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.CLI
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class CLI
{
    /**
     * Sets the process title.
     * @param string $title The new title.
     * @return bool True if the function succeeded.
     */
    public static function cli_set_process_title($title) {}

    /**
     * Returns the current process title as supported by the operating system.
     * @return string The process title or null in case of error.
     */
    public static function cli_get_process_title() {}

}
