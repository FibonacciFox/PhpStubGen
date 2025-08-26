<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.GlyphInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single glyph.
 */
class GlyphInfo extends \System\ValueType
{
    /**
     * @var int
     * Get the glyph index.
     */
    public $GlyphIndex;

    /**
     * @var int
     * Get the glyph cluster.
     */
    public $GlyphCluster;

    /**
     * @var float
     * Get the glyph advance.
     */
    public $GlyphAdvance;

    /**
     * @var \Avalonia\Vector
     * Get the glyph offset.
     */
    public $GlyphOffset;

    /**
     * @method bool Equals(\Avalonia\Media\TextFormatting\GlyphInfo $other)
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
