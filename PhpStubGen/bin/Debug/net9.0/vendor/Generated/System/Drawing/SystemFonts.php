<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.SystemFonts
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SystemFonts
{
    /**
     * @var \System\Drawing\Font
     */
    public static $CaptionFont;

    /**
     * @var \System\Drawing\Font
     */
    public static $DefaultFont;

    /**
     * @var \System\Drawing\Font
     */
    public static $DialogFont;

    /**
     * @var \System\Drawing\Font
     */
    public static $IconTitleFont;

    /**
     * @var \System\Drawing\Font
     */
    public static $MenuFont;

    /**
     * @var \System\Drawing\Font
     */
    public static $MessageBoxFont;

    /**
     * @var \System\Drawing\Font
     */
    public static $SmallCaptionFont;

    /**
     * @var \System\Drawing\Font
     */
    public static $StatusFont;

    /**
     * @param string $systemFontName
     * @return \System\Drawing\Font
     */
    public static function GetFontByName($systemFontName) {}

}
