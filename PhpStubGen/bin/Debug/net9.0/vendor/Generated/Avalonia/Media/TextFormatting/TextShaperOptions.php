<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextShaperOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Options to customize text shaping.
 */
class TextShaperOptions extends \System\ValueType
{
    /**
     * @var \Avalonia\Media\IGlyphTypeface
     * Get the typeface.
     */
    public $Typeface;

    /**
     * @var float
     * Get the font rendering em size.
     */
    public $FontRenderingEmSize;

    /**
     * @var int
     * Get the bidi level of the text.
     */
    public $BidiLevel;

    /**
     * @var \System\Globalization\CultureInfo
     * Get the culture.
     */
    public $Culture;

    /**
     * @var float
     * Get the incremental tab width.
     */
    public $IncrementalTabWidth;

    /**
     * @var float
     * Get the letter spacing.
     */
    public $LetterSpacing;

    /**
     * @method bool Equals(\Avalonia\Media\TextFormatting\TextShaperOptions $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
