<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.Typeface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a typeface.
 */
class Typeface extends \System\ValueType
{
    /**
     * @var \Avalonia\Media\Typeface
     */
    public static $Default;

    /**
     * @var \Avalonia\Media\FontFamily
     * Gets the font family.
     */
    public $FontFamily;

    /**
     * @var \Avalonia\Media\FontStyle
     * Gets the font style.
     */
    public $Style;

    /**
     * @var \Avalonia\Media\FontWeight
     * Gets the font weight.
     */
    public $Weight;

    /**
     * @var \Avalonia\Media\FontStretch
     * Gets the font stretch.
     */
    public $Stretch;

    /**
     * @var \Avalonia\Media\IGlyphTypeface
     * Gets the glyph typeface.
     */
    public $GlyphTypeface;

    /**
     * @method bool Equals(\Avalonia\Media\Typeface $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
