<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.GlyphMetrics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GlyphMetrics extends \System\ValueType
{
    /**
     * @var int
     * Distance from the x-origin to the left extremum of the glyph.
     */
    public $XBearing;

    /**
     * @var int
     * Distance from the top extremum of the glyph to the y-origin.
     */
    public $YBearing;

    /**
     * @var int
     * Distance from the left extremum of the glyph to the right extremum.
     */
    public $Width;

    /**
     * @var int
     * Distance from the top extremum of the glyph to the bottom extremum.
     */
    public $Height;

    /**
     * @method bool Equals(\Avalonia\Media\GlyphMetrics $other)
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
