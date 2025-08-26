<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting\Unicode;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.Unicode.Codepoint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Codepoint extends \System\ValueType
{
    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\Codepoint
     * The replacement codepoint that is used for non supported values.
     */
    public static $ReplacementCodepoint;

    /**
     * @var int
     * Get the codepoint's value.
     */
    public $Value;

    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\GeneralCategory
     * Gets the .
     */
    public $GeneralCategory;

    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\Script
     * Gets the .
     */
    public $Script;

    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\BidiClass
     * Gets the .
     */
    public $BiDiClass;

    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\BidiPairedBracketType
     * Gets the .
     */
    public $PairedBracketType;

    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\LineBreakClass
     * Gets the .
     */
    public $LineBreakClass;

    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\GraphemeBreakClass
     * Gets the .
     */
    public $GraphemeBreakClass;

    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\EastAsianWidthClass
     * Gets the .
     */
    public $EastAsianWidthClass;

    /**
     * @var bool
     * Determines whether this  is an east asian char.
     */
    public $IsEastAsian;

    /**
     * @var bool
     * Determines whether this  is a break char.
     */
    public $IsBreakChar;

    /**
     * @var bool
     * Determines whether this  is white space.
     */
    public $IsWhiteSpace;

    /**
     * @method bool Equals(\Avalonia\Media\TextFormatting\Unicode\Codepoint $other)
     */
    /**
     * Returns  if  is between and , inclusive.
     * @param \Avalonia\Media\TextFormatting\Unicode\Codepoint $cp
     * @param int $lowerBound
     * @param int $upperBound
     * @return bool
     */
    public static function IsInRangeInclusive($cp, $lowerBound, $upperBound) {}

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
