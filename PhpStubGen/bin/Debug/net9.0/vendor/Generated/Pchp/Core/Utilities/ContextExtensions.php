<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.ContextExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Extension context methods.
 */
abstract class ContextExtensions
{
    /**
     * @var \Pchp\Core\Context
     * A lazily instantiated instance of  for the current runtime context.
     */
    public static $CurrentContext;

    /**
     * Gets runtime informational version including suffix if provided.
     * @return string
     */
    public static function GetRuntimeInformationalVersion() {}

    /**
     * Gets runtime version suffix including the leading dash, or empty string if runtime is build without suffix.
     * @return string
     */
    public static function GetRuntimeVersionSuffix() {}

    /**
     * Gets value indicating whether the runtime was built as debug.
     * @return bool
     */
    public static function IsDebugRuntime() {}

    /**
     * Gets the type containing the script's main method.
     * @param \Pchp\Core\Context\ScriptInfo $script
     * @return \System\Type
     */
    public static function GetScriptTypeFromScript($script) {}

}
