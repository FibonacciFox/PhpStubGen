<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKFontStyle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a particular style (bold, italic, condensed) of a typeface.
 */
class SKFontStyle extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var int
     * Gets the weight of this style.
     */
    public $Weight;

    /**
     * @var int
     * Gets the width of this style.
     */
    public $Width;

    /**
     * @var \SkiaSharp\SKFontStyleSlant
     * Gets the slant of this style.
     */
    public $Slant;

    /**
     * @var \SkiaSharp\SKFontStyle
     * Gets a new normal (upright and not bold) font style.
     */
    public static $Normal;

    /**
     * @var \SkiaSharp\SKFontStyle
     * Gets a new upright font style that is bold.
     */
    public static $Bold;

    /**
     * @var \SkiaSharp\SKFontStyle
     * Gets a new italic font style.
     */
    public static $Italic;

    /**
     * @var \SkiaSharp\SKFontStyle
     * Gets a new italic font style that is bold.
     */
    public static $BoldItalic;

}
