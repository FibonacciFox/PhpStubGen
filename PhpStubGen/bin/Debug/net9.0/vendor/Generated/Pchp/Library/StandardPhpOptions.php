<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.StandardPhpOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Manages association of PHP option names and flags.
 */
abstract class StandardPhpOptions
{
    /**
     * @var int
     * Gets a number of registered options.
     */
    public static $Count;

    /**
     * @param \Pchp\Library\StandardPhpOptions\IniAction $action
     * @return bool
     */
    public static function IsGet($action) {}

    /**
     * @param \Pchp\Library\StandardPhpOptions\IniAction $action
     * @return bool
     */
    public static function IsSet($action) {}

    /**
     * Registeres a standard configuration option. Not thread safe.
     * @param string $name A case-sensitive unique option name.
     * @param \Pchp\Library\StandardPhpOptions\IniFlags $flags Flags.
     * @param \Pchp\Library\StandardPhpOptions\GetSetDelegate $gsr A delegate pointing to a method which will perform option's value getting, setting, and restoring.
     * @param string $extension A case-sensitive name of the extension which the option belongs to. Can be a null reference.
     * @return void
     */
    public static function Register($name, $flags, $gsr, $extension = null) {}

    /**
     * @param string $name
     * @return \Pchp\Library\StandardPhpOptions\OptionDefinition
     */
    public static function GetOption($name) {}

    /**
     * Formats a state of the specified option into .
     * @param \Pchp\Library\StandardPhpOptions\IniFlags $flags The option's flag.
     * @param \Pchp\Core\PhpValue $defaultValue A default value of the option.
     * @param \Pchp\Core\PhpValue $localValue A script local value of the option.
     * @return \Pchp\Core\PhpArray An array containig keys "global_value", "local_value", "access".
     */
    public static function FormatOptionState($flags, $defaultValue, $localValue) {}

}
