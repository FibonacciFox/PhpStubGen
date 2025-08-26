<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKFontMetrics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Structure to represent measurements for a font.
 */
class SKFontMetrics extends \System\ValueType
{
    /**
     * @var float
     * Gets the greatest distance above the baseline for any glyph.
     */
    public $Top;

    /**
     * @var float
     * Gets the recommended distance above the baseline.
     */
    public $Ascent;

    /**
     * @var float
     * Gets the recommended distance below the baseline.
     */
    public $Descent;

    /**
     * @var float
     * Gets the greatest distance below the baseline for any glyph.
     */
    public $Bottom;

    /**
     * @var float
     * Gets the recommended distance to add between lines of text.
     */
    public $Leading;

    /**
     * @var float
     * Gets the average character width.
     */
    public $AverageCharacterWidth;

    /**
     * @var float
     * Gets the max character width.
     */
    public $MaxCharacterWidth;

    /**
     * @var float
     * Gets the minimum bounding box x value for all glyphs.
     */
    public $XMin;

    /**
     * @var float
     * Gets the maximum bounding box x value for all glyphs.
     */
    public $XMax;

    /**
     * @var float
     * Gets the height of an 'x' in px.
     */
    public $XHeight;

    /**
     * @var float
     * Gets the cap height.
     */
    public $CapHeight;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * To be added.
     * @param \SkiaSharp\SKFontMetrics $obj To be added.
     * @return bool To be added.
     */
    public function Equals($obj) {}

    /**
     * To be added.
     * @return int To be added.
     */
    public function GetHashCode() {}

}
