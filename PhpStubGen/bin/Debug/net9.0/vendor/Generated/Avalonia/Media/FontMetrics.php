<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.FontMetrics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The font metrics is holding information about a font's ascent, descent, etc. in design em units.
 */
class FontMetrics extends \System\ValueType
{
    /**
     * @var int
     * Gets the font design units per em.
     */
    public $DesignEmHeight;

    /**
     * @var bool
     * A  value indicating whether all glyphs in the font have the same advancement.
     */
    public $IsFixedPitch;

    /**
     * @var int
     * Gets the recommended distance above the baseline in design em size.
     */
    public $Ascent;

    /**
     * @var int
     * Gets the recommended distance under the baseline in design em size.
     */
    public $Descent;

    /**
     * @var int
     * Gets the recommended additional space between two lines of text in design em size.
     */
    public $LineGap;

    /**
     * @var int
     * Gets the recommended line spacing of a formed text line.
     */
    public $LineSpacing;

    /**
     * @var int
     * Gets a value that indicates the distance of the underline from the baseline in design em size.
     */
    public $UnderlinePosition;

    /**
     * @var int
     * Gets a value that indicates the thickness of the underline in design em size.
     */
    public $UnderlineThickness;

    /**
     * @var int
     * Gets a value that indicates the distance of the strikethrough from the baseline in design em size.
     */
    public $StrikethroughPosition;

    /**
     * @var int
     * Gets a value that indicates the thickness of the underline in design em size.
     */
    public $StrikethroughThickness;

    /**
     * @method bool Equals(\Avalonia\Media\FontMetrics $other)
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
