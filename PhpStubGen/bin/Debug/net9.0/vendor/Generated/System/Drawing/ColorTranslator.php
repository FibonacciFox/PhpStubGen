<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.ColorTranslator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ColorTranslator
{
    /**
     * @param string $htmlColor
     * @return \System\Drawing\Color
     */
    public static function FromHtml($htmlColor) {}

    /**
     * @param int $oleColor
     * @return \System\Drawing\Color
     */
    public static function FromOle($oleColor) {}

    /**
     * @param int $win32Color
     * @return \System\Drawing\Color
     */
    public static function FromWin32($win32Color) {}

    /**
     * @param \System\Drawing\Color $c
     * @return string
     */
    public static function ToHtml($c) {}

    /**
     * @param \System\Drawing\Color $c
     * @return int
     */
    public static function ToOle($c) {}

    /**
     * @param \System\Drawing\Color $c
     * @return int
     */
    public static function ToWin32($c) {}

}
