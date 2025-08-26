<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting\Unicode;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.Unicode.Grapheme
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the smallest unit of a writing system of any given language.
 */
class Grapheme extends \System\ValueType
{
    /**
     * @var \Avalonia\Media\TextFormatting\Unicode\Codepoint
     * The first  of the grapheme cluster.
     */
    public $FirstCodepoint;

    /**
     * @var int
     * Gets the starting code unit offset of this grapheme inside its containing text.
     */
    public $Offset;

    /**
     * @var int
     * Gets the length of this grapheme, in code units.
     */
    public $Length;

}
