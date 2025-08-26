<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKFontStyleSet
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represets the set of styles for a particular font family.
 */
class SKFontStyleSet extends \SkiaSharp\SKObject implements \SkiaSharp\ISKReferenceCounted
{
    /**
     * @var int
     * Gets the number of font styles in the set.
     */
    public $Count;

    /**
     * @method \SkiaSharp\SKTypeface CreateTypeface(\SkiaSharp\SKFontStyle $style)
     */
    /**
     * Returns the name of the font style.
     * @param int $index The index of the font style.
     * @return string Returns the name of the font style.
     */
    public function GetStyleName($index) {}

    /**
     * Creates a new  with the style that is the closest match to the style at the specified index.
     * @param int $index The index of the font style to match.
     * @return \SkiaSharp\SKTypeface Returns the new .
     */
    public function CreateTypeface($index) {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

}
