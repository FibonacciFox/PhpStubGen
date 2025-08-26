<?php
declare(strict_types=1);

namespace Avalonia\Media\TextFormatting;

/**
 * Stub generated from .NET type Avalonia.Media.TextFormatting.TextRunProperties
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a set of properties, such as typeface or foreground brush, that can be applied to a TextRun object. This is an abstract class.
 */
abstract class TextRunProperties
{
    /**
     * @var \Avalonia\Media\Typeface
     * Run typeface
     */
    public $Typeface;

    /**
     * @var float
     * Em size of font used to format and display text
     */
    public $FontRenderingEmSize;

    /**
     * @var \Avalonia\Media\TextDecorationCollection
     * Run TextDecorations.
     */
    public $TextDecorations;

    /**
     * @var \Avalonia\Media\IBrush
     * Brush used to fill text.
     */
    public $ForegroundBrush;

    /**
     * @var \Avalonia\Media\IBrush
     * Brush used to paint background of run.
     */
    public $BackgroundBrush;

    /**
     * @var \System\Globalization\CultureInfo
     * Run text culture.
     */
    public $CultureInfo;

    /**
     * @var \Avalonia\Media\FontFeatureCollection
     * Optional features of used font.
     */
    public $FontFeatures;

    /**
     * @var \Avalonia\Media\BaselineAlignment
     * Run vertical box alignment
     */
    public $BaselineAlignment;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Avalonia\Media\TextFormatting\TextRunProperties $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
