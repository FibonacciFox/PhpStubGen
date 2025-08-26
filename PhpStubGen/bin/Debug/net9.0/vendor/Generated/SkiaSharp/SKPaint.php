<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKPaint
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Holds the style and color information about how to draw geometries, text and bitmaps.
 */
class SKPaint extends \SkiaSharp\SKObject implements \SkiaSharp\ISKSkipObjectRegistration
{
    /**
     * @var bool
     * Gets or sets a value indicating whether anti-aliasing is enabled.
     */
    public $IsAntialias;

    /**
     * @var bool
     * Gets or sets a value indicating whether dithering is enabled.
     */
    public $IsDither;

    /**
     * @var bool
     * Gets or sets a value indicating whether the text is vertical or horizontal is enabled.
     */
    public $IsVerticalText;

    /**
     * @var bool
     * Gets or sets a value indicating whether text is linear.
     */
    public $IsLinearText;

    /**
     * @var bool
     * Gets or sets a value indicating whether to use subpixel text positioning.
     */
    public $SubpixelText;

    /**
     * @var bool
     * Gets or sets a value indicating whether LCD text rendering is enabled.
     */
    public $LcdRenderText;

    /**
     * @var bool
     * Gets or sets a value indicating whether text is an embedded bitmap.
     */
    public $IsEmbeddedBitmapText;

    /**
     * @var bool
     * Gets or sets a value indicating whether auto-hinting is enabled.
     */
    public $IsAutohinted;

    /**
     * @var \SkiaSharp\SKPaintHinting
     * Gets or sets the level of hinting to be performed.
     */
    public $HintingLevel;

    /**
     * @var bool
     * Gets or sets a value indicating whether fake bold text is enabled.
     */
    public $FakeBoldText;

    /**
     * @var bool
     * Gets or sets a value indicating whether device kerning is enabled.
     */
    public $DeviceKerningEnabled;

    /**
     * @var bool
     * Gets or sets a value indicating whether to paint a stroke or the fill.
     */
    public $IsStroke;

    /**
     * @var \SkiaSharp\SKPaintStyle
     * Gets or sets the painting style.
     */
    public $Style;

    /**
     * @var \SkiaSharp\SKColor
     * Gets or sets the paint's foreground color.
     */
    public $Color;

    /**
     * @var \SkiaSharp\SKColorF
     * To be added.
     */
    public $ColorF;

    /**
     * @var float
     * Gets or sets the paint's stroke width.
     */
    public $StrokeWidth;

    /**
     * @var float
     * Gets or sets the paint's miter limit.
     */
    public $StrokeMiter;

    /**
     * @var \SkiaSharp\SKStrokeCap
     * Gets or sets a value indicating how the start and end of stroked lines and paths are treated.
     */
    public $StrokeCap;

    /**
     * @var \SkiaSharp\SKStrokeJoin
     * Gets or sets the path's join type.
     */
    public $StrokeJoin;

    /**
     * @var \SkiaSharp\SKShader
     * Gets or sets the shader to use when painting.
     */
    public $Shader;

    /**
     * @var \SkiaSharp\SKMaskFilter
     * Gets or sets the mask filter to use when painting.
     */
    public $MaskFilter;

    /**
     * @var \SkiaSharp\SKColorFilter
     * Gets or sets the paint's color filter.
     */
    public $ColorFilter;

    /**
     * @var \SkiaSharp\SKImageFilter
     * Gets or sets the image filter.
     */
    public $ImageFilter;

    /**
     * @var \SkiaSharp\SKBlendMode
     * Gets or sets the blend mode.
     */
    public $BlendMode;

    /**
     * @var \SkiaSharp\SKFilterQuality
     * Gets or sets the filter quality of the current paint.
     */
    public $FilterQuality;

    /**
     * @var \SkiaSharp\SKTypeface
     * Gets or sets the typeface used when painting text. May be .
     */
    public $Typeface;

    /**
     * @var float
     * Gets or sets the text height in pixels.
     */
    public $TextSize;

    /**
     * @var \SkiaSharp\SKTextAlign
     * Gets or sets the path's align value.
     */
    public $TextAlign;

    /**
     * @var \SkiaSharp\SKTextEncoding
     * Gets or sets the encoding used when drawing or measuring text.
     */
    public $TextEncoding;

    /**
     * @var float
     * Gets or sets paint's horizontal scale factor for text.
     */
    public $TextScaleX;

    /**
     * @var float
     * Gets or sets paint's horizontal skew factor for text.
     */
    public $TextSkewX;

    /**
     * @var \SkiaSharp\SKPathEffect
     * Gets or sets the path effect to use when painting.
     */
    public $PathEffect;

    /**
     * @var float
     * Gets the recommend line spacing.
     */
    public $FontSpacing;

    /**
     * @var \SkiaSharp\SKFontMetrics
     * Gets the font metrics for the current typeface.
     */
    public $FontMetrics;

    /**
     * @method float MeasureText(array $text)
     * @method float MeasureText(\System\IntPtr $buffer, int $length)
     * @method float MeasureText(\System\IntPtr $buffer, \System\IntPtr $length)
     * @method int BreakText(array $text, float $maxWidth)
     * @method int BreakText(\System\IntPtr $buffer, int $length, float $maxWidth)
     * @method int BreakText(\System\IntPtr $buffer, \System\IntPtr $length, float $maxWidth)
     * @method \SkiaSharp\SKPath GetTextPath(string $text, float $x, float $y)
     * @method \SkiaSharp\SKPath GetTextPath(array $text, float $x, float $y)
     * @method \SkiaSharp\SKPath GetTextPath(\System\IntPtr $buffer, int $length, float $x, float $y)
     * @method \SkiaSharp\SKPath GetTextPath(\System\IntPtr $buffer, \System\IntPtr $length, float $x, float $y)
     * @method \SkiaSharp\SKPath GetTextPath(array $text, array $points)
     * @method \SkiaSharp\SKPath GetTextPath(\System\IntPtr $buffer, int $length, array $points)
     * @method \SkiaSharp\SKPath GetTextPath(\System\IntPtr $buffer, \System\IntPtr $length, array $points)
     * @method \SkiaSharp\SKPath GetFillPath(\SkiaSharp\SKPath $src, float $resScale)
     * @method \SkiaSharp\SKPath GetFillPath(\SkiaSharp\SKPath $src, \SkiaSharp\SKRect $cullRect)
     * @method \SkiaSharp\SKPath GetFillPath(\SkiaSharp\SKPath $src, \SkiaSharp\SKRect $cullRect, float $resScale)
     * @method bool GetFillPath(\SkiaSharp\SKPath $src, \SkiaSharp\SKPath $dst)
     * @method bool GetFillPath(\SkiaSharp\SKPath $src, \SkiaSharp\SKPath $dst, float $resScale)
     * @method bool GetFillPath(\SkiaSharp\SKPath $src, \SkiaSharp\SKPath $dst, \SkiaSharp\SKRect $cullRect)
     * @method bool GetFillPath(\SkiaSharp\SKPath $src, \SkiaSharp\SKPath $dst, \SkiaSharp\SKRect $cullRect, float $resScale)
     * @method int CountGlyphs(array $text)
     * @method int CountGlyphs(\System\IntPtr $text, int $length)
     * @method int CountGlyphs(\System\IntPtr $text, \System\IntPtr $length)
     * @method array GetGlyphs(array $text)
     * @method array GetGlyphs(\System\IntPtr $text, int $length)
     * @method array GetGlyphs(\System\IntPtr $text, \System\IntPtr $length)
     * @method bool ContainsGlyphs(array $text)
     * @method bool ContainsGlyphs(\System\IntPtr $text, int $length)
     * @method bool ContainsGlyphs(\System\IntPtr $text, \System\IntPtr $length)
     * @method array GetGlyphPositions(\System\IntPtr $text, int $length, \SkiaSharp\SKPoint $origin)
     * @method array GetGlyphOffsets(\System\IntPtr $text, int $length, float $origin)
     * @method array GetGlyphWidths(array $text)
     * @method array GetGlyphWidths(\System\IntPtr $text, int $length)
     * @method array GetGlyphWidths(\System\IntPtr $text, \System\IntPtr $length)
     * @method array GetTextIntercepts(string $text, float $x, float $y, float $upperBounds, float $lowerBounds)
     * @method array GetTextIntercepts(array $text, float $x, float $y, float $upperBounds, float $lowerBounds)
     * @method array GetTextIntercepts(\System\IntPtr $text, \System\IntPtr $length, float $x, float $y, float $upperBounds, float $lowerBounds)
     * @method array GetTextIntercepts(\System\IntPtr $text, int $length, float $x, float $y, float $upperBounds, float $lowerBounds)
     * @method array GetPositionedTextIntercepts(array $text, array $positions, float $upperBounds, float $lowerBounds)
     * @method array GetPositionedTextIntercepts(\System\IntPtr $text, int $length, array $positions, float $upperBounds, float $lowerBounds)
     * @method array GetPositionedTextIntercepts(\System\IntPtr $text, \System\IntPtr $length, array $positions, float $upperBounds, float $lowerBounds)
     * @method array GetHorizontalTextIntercepts(array $text, array $xpositions, float $y, float $upperBounds, float $lowerBounds)
     * @method array GetHorizontalTextIntercepts(\System\IntPtr $text, int $length, array $xpositions, float $y, float $upperBounds, float $lowerBounds)
     * @method array GetHorizontalTextIntercepts(\System\IntPtr $text, \System\IntPtr $length, array $xpositions, float $y, float $upperBounds, float $lowerBounds)
     */
    /**
     * Resets all the paint properties to their defaults.
     * @return void
     */
    public function Reset() {}

    /**
     * To be added.
     * @param \SkiaSharp\SKColorF $color To be added.
     * @param \SkiaSharp\SKColorSpace $colorspace To be added.
     * @return void
     */
    public function SetColor($color, $colorspace) {}

    /**
     * Creates a copy of the current paint.
     * @return \SkiaSharp\SKPaint Returns the copy.
     */
    public function Clone() {}

    /**
     * Measures the specified text.
     * @param string $text The text to be measured.
     * @return float Returns the width of the text.
     */
    public function MeasureText($text) {}

    /**
     * Measure the text, stopping early if the measured width exceeds .
     * @param string $text The text to be measured.
     * @param float $maxWidth The maximum width. Only the subset of text whose accumulated widths are <= maxWidth are measured.
     * @return int Returns the number of characters of text that were measured.
     */
    public function BreakText($text, $maxWidth) {}

    /**
     * Returns the path (outline) for the specified text.
     * @param string $text The text to generate an outline for.
     * @param array $points The position to use for each glyph in the text.
     * @return \SkiaSharp\SKPath Returns the  containing the outline of the text.
     */
    public function GetTextPath($text, $points) {}

    /**
     * Creates a new path from the result of applying any and all effects to a source path.
     * @param \SkiaSharp\SKPath $src The source path.
     * @return \SkiaSharp\SKPath Returns the resulting fill path, or null if the source path should be drawn with a hairline.
     */
    public function GetFillPath($src) {}

    /**
     * Returns the number of glyphs in text.
     * @param string $text The text.
     * @return int Returns the number of glyphs in text.
     */
    public function CountGlyphs($text) {}

    /**
     * Converts text into glyph indices.
     * @param string $text The text.
     * @return array Returns the glyph indices.
     */
    public function GetGlyphs($text) {}

    /**
     * Returns a value indicating whether or not all the characters corresponds to a non-zero glyph index.
     * @param string $text The text.
     * @return bool Returns true if all the characters corresponds to a non-zero glyph index, otherwise false if any characters in text are not supported in the typeface.
     */
    public function ContainsGlyphs($text) {}

    /**
     * To be added.
     * @param string $text To be added.
     * @param \SkiaSharp\SKPoint $origin To be added.
     * @return array To be added.
     */
    public function GetGlyphPositions($text, $origin = null) {}

    /**
     * To be added.
     * @param string $text To be added.
     * @param float $origin To be added.
     * @return array To be added.
     */
    public function GetGlyphOffsets($text, $origin = null) {}

    /**
     * Retrieves the advance for each glyph in the text.
     * @param string $text The text.
     * @return array Returns the text advances for each glyph.
     */
    public function GetGlyphWidths($text) {}

    /**
     * Calculate the intersections of two parallel lines and the glyphs.
     * @param \SkiaSharp\SKTextBlob $text The text blob.
     * @param float $upperBounds The upper line parallel to the advance.
     * @param float $lowerBounds The lower line parallel to the advance.
     * @return array Returns the intersections of two parallel lines and the glyphs.
     */
    public function GetTextIntercepts($text, $upperBounds, $lowerBounds) {}

    /**
     * Calculate the intersections of two parallel lines and the glyphs.
     * @param string $text The text.
     * @param array $positions The positions of each glyph.
     * @param float $upperBounds The upper line parallel to the advance.
     * @param float $lowerBounds The lower line parallel to the advance.
     * @return array Returns the intersections of two parallel lines and the glyphs.
     */
    public function GetPositionedTextIntercepts($text, $positions, $upperBounds, $lowerBounds) {}

    /**
     * Calculate the intersections of two parallel lines and the glyphs.
     * @param string $text The text.
     * @param array $xpositions The positions of each glyph in the horizontal direction.
     * @param float $y The positions of all the glyphs along the y-coordinate.
     * @param float $upperBounds The upper line parallel to the advance.
     * @param float $lowerBounds The lower line parallel to the advance.
     * @return array Returns the intersections of two parallel lines and the glyphs.
     */
    public function GetHorizontalTextIntercepts($text, $xpositions, $y, $upperBounds, $lowerBounds) {}

    /**
     * To be added.
     * @return \SkiaSharp\SKFont To be added.
     */
    public function ToFont() {}

}
