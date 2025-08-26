<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.FormattedText
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The FormattedText class is targeted at programmers needing to add some simple text to a MIL visual.
 */
class FormattedText
{
    /**
     * @var \Avalonia\Media\FlowDirection
     * Defines the flow direction
     */
    public $FlowDirection;

    /**
     * @var \Avalonia\Media\TextAlignment
     * Defines the alignment of text within the column
     */
    public $TextAlignment;

    /**
     * @var float
     * Gets or sets the height of, or the spacing between, each line where zero represents the default line height.
     */
    public $LineHeight;

    /**
     * @var float
     * The MaxTextWidth property defines the alignment edges for the FormattedText. For example, left aligned text is wrapped such that the leftmost glyph alignment point on each line falls exactly on the left edge of the rectangle. Note that for many fonts, especially in italic style, some glyph strokes may extend beyond the edges of the alignment rectangle. For this reason, it is recommended that clients draw text with at least 1/6 em (i.e of the font size) unused margin space either side. Zero value of MaxTextWidth is equivalent to the maximum possible paragraph width.
     */
    public $MaxTextWidth;

    /**
     * @var float
     * Sets the maximum length of a column of text. The last line of text displayed is the last whole line that will fit within this limit, or the nth line as specified by MaxLineCount, whichever occurs first. Use the Trimming property to control how the omission of text is indicated.
     */
    public $MaxTextHeight;

    /**
     * @var int
     * Defines the maximum number of lines to display. The last line of text displayed is the lineCount-1'th line, or the last whole line that will fit within the count set by MaxTextHeight, whichever occurs first. Use the Trimming property to control how the omission of text is indicated
     */
    public $MaxLineCount;

    /**
     * @var \Avalonia\Media\TextTrimming
     * Defines how omission of text is indicated. CharacterEllipsis trimming allows partial words to be displayed, while WordEllipsis removes whole words to fit. Both guarantee to include an ellipsis ('...') at the end of the lines where text has been trimmed as a result of line and column limits.
     */
    public $Trimming;

    /**
     * @var float
     * The distance from the top of the first line to the bottom of the last line.
     */
    public $Height;

    /**
     * @var float
     * The distance from the topmost black pixel of the first line to the bottommost black pixel of the last line.
     */
    public $Extent;

    /**
     * @var float
     * The distance from the top of the first line to the baseline of the first line.
     */
    public $Baseline;

    /**
     * @var float
     * The distance from the bottom of the last line to the extent bottom.
     */
    public $OverhangAfter;

    /**
     * @var float
     * The maximum distance from the leading black pixel to the leading alignment point of a line.
     */
    public $OverhangLeading;

    /**
     * @var float
     * The maximum distance from the trailing black pixel to the trailing alignment point of a line.
     */
    public $OverhangTrailing;

    /**
     * @var float
     * The maximum advance width between the leading and trailing alignment points of a line, excluding the width of whitespace characters at the end of the line.
     */
    public $Width;

    /**
     * @var float
     * The maximum advance width between the leading and trailing alignment points of a line, including the width of whitespace characters at the end of the line.
     */
    public $WidthIncludingTrailingWhitespace;

    /**
     * @method void SetForegroundBrush(\Avalonia\Media\IBrush $foregroundBrush, int $startIndex, int $count)
     * @method void SetFontFeatures(\Avalonia\Media\FontFeatureCollection $fontFeatures, int $startIndex, int $count)
     * @method void SetFontFamily(string $fontFamily, int $startIndex, int $count)
     * @method void SetFontFamily(\Avalonia\Media\FontFamily $fontFamily)
     * @method void SetFontFamily(\Avalonia\Media\FontFamily $fontFamily, int $startIndex, int $count)
     * @method void SetFontSize(float $emSize, int $startIndex, int $count)
     * @method void SetCulture(\System\Globalization\CultureInfo $culture, int $startIndex, int $count)
     * @method void SetFontWeight(\Avalonia\Media\FontWeight $weight, int $startIndex, int $count)
     * @method void SetFontStyle(\Avalonia\Media\FontStyle $style, int $startIndex, int $count)
     * @method void SetFontTypeface(\Avalonia\Media\Typeface $typeface, int $startIndex, int $count)
     * @method void SetTextDecorations(\Avalonia\Media\TextDecorationCollection $textDecorations, int $startIndex, int $count)
     * @method \Avalonia\Media\Geometry BuildHighlightGeometry(\Avalonia\Point $origin, int $startIndex, int $count)
     */
    /**
     * Sets foreground brush used for drawing text
     * @param \Avalonia\Media\IBrush $foregroundBrush Foreground brush
     * @return void
     */
    public function SetForegroundBrush($foregroundBrush) {}

    /**
     * Sets or changes the font features for the text object
     * @param \Avalonia\Media\FontFeatureCollection $fontFeatures Feature collection
     * @return void
     */
    public function SetFontFeatures($fontFeatures) {}

    /**
     * Sets or changes the font family for the text object
     * @param string $fontFamily Font family name
     * @return void
     */
    public function SetFontFamily($fontFamily) {}

    /**
     * Sets or changes the font em size measured in MIL units
     * @param float $emSize Font em size
     * @return void
     */
    public function SetFontSize($emSize) {}

    /**
     * Sets or changes the culture for the text object.
     * @param \System\Globalization\CultureInfo $culture The new culture for the text object.
     * @return void
     */
    public function SetCulture($culture) {}

    /**
     * Sets or changes the font weight
     * @param \Avalonia\Media\FontWeight $weight Font weight
     * @return void
     */
    public function SetFontWeight($weight) {}

    /**
     * Sets or changes the font style
     * @param \Avalonia\Media\FontStyle $style Font style
     * @return void
     */
    public function SetFontStyle($style) {}

    /**
     * Sets or changes the type face
     * @param \Avalonia\Media\Typeface $typeface Typeface
     * @return void
     */
    public function SetFontTypeface($typeface) {}

    /**
     * Sets or changes the text decorations
     * @param \Avalonia\Media\TextDecorationCollection $textDecorations Text decorations
     * @return void
     */
    public function SetTextDecorations($textDecorations) {}

    /**
     * Sets the array of lengths, which will be applied to each line of text in turn. If the text covers more lines than there are entries in the length array, the last entry is reused as many times as required. The maxTextWidths array overrides the MaxTextWidth property.
     * @param array $maxTextWidths The max text width array
     * @return void
     */
    public function SetMaxTextWidths($maxTextWidths) {}

    /**
     * Obtains a copy of the array of lengths, which will be applied to each line of text in turn. If the text covers more lines than there are entries in the length array, the last entry is reused as many times as required. The maxTextWidths array overrides the MaxTextWidth property.
     * @return array The copy of max text width array
     */
    public function GetMaxTextWidths() {}

    /**
     * Obtains geometry for the text, including underlines and strikethroughs.
     * @param \Avalonia\Point $origin The left top origin of the resulting geometry.
     * @return \Avalonia\Media\Geometry The geometry returned contains the combined geometry of all of the glyphs, underlines and strikeThroughs that represent the formatted text. Overlapping contours are merged by performing a Boolean union operation.
     */
    public function BuildGeometry($origin) {}

    /**
     * Builds a highlight geometry object.
     * @param \Avalonia\Point $origin The origin of the highlight region
     * @return \Avalonia\Media\Geometry Geometry that surrounds the text.
     */
    public function BuildHighlightGeometry($origin) {}

}
