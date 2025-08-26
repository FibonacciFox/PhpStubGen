<?php
declare(strict_types=1);

namespace HarfBuzzSharp;

/**
 * Stub generated from .NET type HarfBuzzSharp.Buffer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Buffer extends \HarfBuzzSharp\NativeObject
{
    /**
     * @var \HarfBuzzSharp\ContentType
     */
    public $ContentType;

    /**
     * @var \HarfBuzzSharp\Direction
     */
    public $Direction;

    /**
     * @var \HarfBuzzSharp\Language
     */
    public $Language;

    /**
     * @var \HarfBuzzSharp\BufferFlags
     */
    public $Flags;

    /**
     * @var \HarfBuzzSharp\ClusterLevel
     */
    public $ClusterLevel;

    /**
     * @var int
     */
    public $ReplacementCodepoint;

    /**
     * @var int
     */
    public $InvisibleGlyph;

    /**
     * @var \HarfBuzzSharp\Script
     */
    public $Script;

    /**
     * @var int
     */
    public $Length;

    /**
     * @var \HarfBuzzSharp\UnicodeFunctions
     */
    public $UnicodeFunctions;

    /**
     * @var array
     */
    public $GlyphInfos;

    /**
     * @var array
     */
    public $GlyphPositions;

    /**
     * @method void Add(int $codepoint, int $cluster)
     * @method void AddUtf8(array $bytes)
     * @method void AddUtf8(\System\IntPtr $text, int $textLength)
     * @method void AddUtf8(\System\IntPtr $text, int $textLength, int $itemOffset, int $itemLength)
     * @method void AddUtf16(string $text, int $itemOffset, int $itemLength)
     * @method void AddUtf16(\System\IntPtr $text, int $textLength)
     * @method void AddUtf16(\System\IntPtr $text, int $textLength, int $itemOffset, int $itemLength)
     * @method void AddUtf32(\System\IntPtr $text, int $textLength)
     * @method void AddUtf32(\System\IntPtr $text, int $textLength, int $itemOffset, int $itemLength)
     * @method void AddCodepoints(\System\IntPtr $text, int $textLength, int $itemOffset, int $itemLength)
     * @method void Append(\HarfBuzzSharp\Buffer $buffer, int $start, int $end)
     * @method string SerializeGlyphs(int $start, int $end)
     * @method string SerializeGlyphs(\HarfBuzzSharp\Font $font)
     * @method string SerializeGlyphs(\HarfBuzzSharp\Font $font, \HarfBuzzSharp\SerializeFormat $format, \HarfBuzzSharp\SerializeFlag $flags)
     * @method string SerializeGlyphs(int $start, int $end, \HarfBuzzSharp\Font $font, \HarfBuzzSharp\SerializeFormat $format, \HarfBuzzSharp\SerializeFlag $flags)
     * @method void DeserializeGlyphs(string $data, \HarfBuzzSharp\Font $font)
     * @method void DeserializeGlyphs(string $data, \HarfBuzzSharp\Font $font, \HarfBuzzSharp\SerializeFormat $format)
     */
    /**
     * @param int $codepoint
     * @param int $cluster
     * @return void
     */
    public function Add($codepoint, $cluster) {}

    /**
     * @param string $utf8text
     * @return void
     */
    public function AddUtf8($utf8text) {}

    /**
     * @param string $text
     * @return void
     */
    public function AddUtf16($text) {}

    /**
     * @param string $text
     * @return void
     */
    public function AddUtf32($text) {}

    /**
     * @param \System\IntPtr $text
     * @param int $textLength
     * @return void
     */
    public function AddCodepoints($text, $textLength) {}

    /**
     * @return void
     */
    public function GuessSegmentProperties() {}

    /**
     * @return void
     */
    public function ClearContents() {}

    /**
     * @return void
     */
    public function Reset() {}

    /**
     * @param \HarfBuzzSharp\Buffer $buffer
     * @return void
     */
    public function Append($buffer) {}

    /**
     * @return void
     */
    public function NormalizeGlyphs() {}

    /**
     * @return void
     */
    public function Reverse() {}

    /**
     * @param int $start
     * @param int $end
     * @return void
     */
    public function ReverseRange($start, $end) {}

    /**
     * @return void
     */
    public function ReverseClusters() {}

    /**
     * @return string
     */
    public function SerializeGlyphs() {}

    /**
     * @param string $data
     * @return void
     */
    public function DeserializeGlyphs($data) {}

}
