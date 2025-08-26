<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.GlyphRun
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a sequence of glyphs from a single face of a single font at a single size, and with a single rendering style.
 */
class GlyphRun implements \System\IDisposable
{
    /**
     * @var \Avalonia\Media\IGlyphTypeface
     * Gets the  for the .
     */
    public $GlyphTypeface;

    /**
     * @var float
     * Gets or sets the em size used for rendering the .
     */
    public $FontRenderingEmSize;

    /**
     * @var \Avalonia\Rect
     * Gets the conservative bounding box of the .
     */
    public $Bounds;

    /**
     * @var \Avalonia\Rect
     */
    public $InkBounds;

    /**
     * @var \Avalonia\Media\GlyphRunMetrics
     */
    public $Metrics;

    /**
     * @var \Avalonia\Point
     * Gets or sets the baseline origin of the.
     */
    public $BaselineOrigin;

    /**
     * @var int
     * Gets or sets the bidirectional nesting level of the .
     */
    public $BiDiLevel;

    /**
     * @var bool
     * Returns true if the text direction is left-to-right. Otherwise, returns false.
     */
    public $IsLeftToRight;

    /**
     * Obtains geometry for the glyph run.
     * @return \Avalonia\Media\Geometry The geometry returned contains the combined geometry of all glyphs in the glyph run.
     */
    public function BuildGeometry() {}

    /**
     * Retrieves the offset from the leading edge of the to the leading or trailing edge of a caret stop containing the specified character hit.
     * @param \Avalonia\Media\CharacterHit $characterHit The  to use for computing the offset.
     * @return float A  that represents the offset from the leading edge of the to the leading or trailing edge of a caret stop containing the character hit.
     */
    public function GetDistanceFromCharacterHit($characterHit) {}

    /**
     * Retrieves the next valid caret character hit in the logical direction in the .
     * @param \Avalonia\Media\CharacterHit $characterHit The  to use for computing the next hit value.
     * @return \Avalonia\Media\CharacterHit A  that represents the next valid caret character hit in the logical direction. If the return value is equal to characterHit, no further navigation is possible in the .
     */
    public function GetNextCaretCharacterHit($characterHit) {}

    /**
     * Retrieves the previous valid caret character hit in the logical direction in the .
     * @param \Avalonia\Media\CharacterHit $characterHit The  to use for computing the previous hit value.
     * @return \Avalonia\Media\CharacterHit A cref="CharacterHit"/> that represents the previous valid caret character hit in the logical direction. If the return value is equal to characterHit, no further navigation is possible in the .
     */
    public function GetPreviousCaretCharacterHit($characterHit) {}

    /**
     * Finds a glyph index for given character index.
     * @param int $characterIndex The character index.
     * @return int The glyph index.
     */
    public function FindGlyphIndex($characterIndex) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \Avalonia\Media\IImmutableGlyphRunReference
     */
    public function TryCreateImmutableGlyphRunReference() {}

}
