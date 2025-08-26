<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.GlyphMetric
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  metric.
 */
class GlyphMetric extends \System\ValueType
{
    /**
     * @var int
     * Gets the Unicode codepoint of the character.
     */
    public $Codepoint;

    /**
     * @var string
     * Gets the UTF-16 encoded character.
     */
    public $Character;

    /**
     * @var \SixLabors\Fonts\FontRectangle
     * Gets the character bounds.
     */
    public $Bounds;

    /**
     * @var bool
     * Gets a value indicating whether the character is a control character.
     */
    public $IsControlCharacter;

    /**
     * @return string
     */
    public function ToString() {}

}
