<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.CurrentPlatform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Platform specific constants.
 */
abstract class CurrentPlatform
{
    /**
     * @var bool
     * Gets value indicating the guest operating.
     */
    public static $IsWindows;

    /**
     * @var bool
     * Gets value indicating the guest operating.
     */
    public static $IsLinux;

    /**
     * @var bool
     * Gets value indicating the guest operating.
     */
    public static $IsOsx;

    /**
     * @var string
     */
    public static $DirectorySeparatorString;

    /**
     * Replaces  to .
     * @param string $path
     * @return string
     */
    public static function NormalizeSlashes($path) {}

}
