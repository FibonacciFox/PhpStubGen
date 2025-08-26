<?php
declare(strict_types=1);

namespace Pchp\Core\Utilities;

/**
 * Stub generated from .NET type Pchp.Core.Utilities.WindowsPlatform
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Windows specific functions.
 */
abstract class WindowsPlatform
{
    /**
     * @method bool Enable_VT100(int $handle_no, bool $enable)
     */
    /**
     * Gets value indicating whether console mode of given Std input/output/error handle has ENABLE_VIRTUAL_TERMINAL_PROCESSING enabled.
     * @param int $handle_no STD_*_handle.
     * @return bool
     */
    public static function Has_VT100($handle_no) {}

    /**
     * @return void
     */
    public static function Enable_VT100() {}

}
