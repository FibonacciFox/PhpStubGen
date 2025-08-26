<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.Autoload
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Autoload
{
    /**
     * @method string spl_autoload_extensions(\Pchp\Core\Context $ctx, string $fileExtensions)
     * @method bool spl_autoload_register(\Pchp\Core\Context $ctx, \Pchp\Core\IPhpCallable $autoloadFunction, bool $throwError, bool $prepend)
     */
    /**
     * This function can be used to manually search for a class or interface using the registered __autoload functions.
     * @param \Pchp\Core\Context $ctx
     * @param string $className
     * @return void
     */
    public static function spl_autoload_call($ctx, $className) {}

    /**
     * Gets comma separated list of extensions for the default spl autoload.
     * @param \Pchp\Core\Context $ctx
     * @return string
     */
    public static function spl_autoload_extensions($ctx) {}

    /**
     * Default SPL autoload that tries to load scripts with name of class name concatenated with autoload extensions.
     * @param \Pchp\Core\Context $ctx
     * @param string $className
     * @return void
     */
    public static function spl_autoload($ctx, $className) {}

    /**
     * Gets array of registered autoload functions. Gets false if SPL autoload was not enabled.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpArray
     */
    public static function spl_autoload_functions($ctx) {}

    /**
     * Registers the default autoload function.
     * @param \Pchp\Core\Context $ctx
     * @return bool
     */
    public static function spl_autoload_register($ctx) {}

    /**
     * Unregisteres the autoload function.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IPhpCallable $autoloadFunction
     * @return bool
     */
    public static function spl_autoload_unregister($ctx, $autoloadFunction) {}

}
