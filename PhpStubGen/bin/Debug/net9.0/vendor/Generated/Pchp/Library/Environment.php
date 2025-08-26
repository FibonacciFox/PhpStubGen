<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Environment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Environment constants and functions.
 */
abstract class Environment
{
    /**
     * @var string
     */
    public static $PHP_OS;

    /**
     * @var string
     * The operating system family PHP was built for. Either of 'Windows', 'BSD', 'OSX', 'Solaris', 'Linux' or 'Unknown'.
     */
    public static $PHP_OS_FAMILY;

    /**
     * @var string
     */
    public static $PHP_EOL;

    /**
     * @var bool
     * Whether the runtime was built in debug configuration.
     */
    public static $ZEND_DEBUG_BUILD;

}
