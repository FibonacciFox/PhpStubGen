<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TextBlock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control that displays a block of text.
 */
class TextBlock extends \Avalonia\Controls\Control implements \Avalonia\Controls\Documents\IInlineHost
{
    /**
     * @var \Avalonia\Media\TextFormatting\TextLayout
     * Gets the  used to render the text.
     */
    public $TextLayout;

    /**
     * @var \Avalonia\Thickness
     * Gets or sets the padding to place around the .
     */
    public $Padding;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush used to paint the control's background.
     */
    public $Background;

    /**
     * @var string
     * Gets or sets the text.
     */
    public $Text;

    /**
     * @var \Avalonia\Media\FontFamily
     * Gets or sets the font family used to draw the control's text.
     */
    public $FontFamily;

    /**
     * @var float
     * Gets or sets the size of the control's text in points.
     */
    public $FontSize;

    /**
     * @var \Avalonia\Media\FontStyle
     * Gets or sets the font style used to draw the control's text.
     */
    public $FontStyle;

    /**
     * @var \Avalonia\Media\FontWeight
     * Gets or sets the font weight used to draw the control's text.
     */
    public $FontWeight;

    /**
     * @var \Avalonia\Media\FontStretch
     * Gets or sets the font stretch used to draw the control's text.
     */
    public $FontStretch;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the brush used to draw the control's text and other foreground elements.
     */
    public $Foreground;

    /**
     * @var float
     * Gets or sets the height of each line of content.
     */
    public $LineHeight;

    /**
     * @var float
     * Gets or sets the extra distance of each line to the next line.
     */
    public $LineSpacing;

    /**
     * @var float
     * Gets or sets the letter spacing.
     */
    public $LetterSpacing;

    /**
     * @var int
     * Gets or sets the maximum number of text lines.
     */
    public $MaxLines;

    /**
     * @var \Avalonia\Media\TextWrapping
     * Gets or sets the control's text wrapping mode.
     */
    public $TextWrapping;

    /**
     * @var \Avalonia\Media\TextTrimming
     * Gets or sets the control's text trimming mode.
     */
    public $TextTrimming;

    /**
     * @var \Avalonia\Media\TextAlignment
     * Gets or sets the text alignment.
     */
    public $TextAlignment;

    /**
     * @var \Avalonia\Media\TextDecorationCollection
     * Gets or sets the text decorations.
     */
    public $TextDecorations;

    /**
     * @var \Avalonia\Media\FontFeatureCollection
     * Gets or sets the font features.
     */
    public $FontFeatures;

    /**
     * @var \Avalonia\Controls\Documents\InlineCollection
     * Gets or sets the inlines.
     */
    public $Inlines;

    /**
     * @var float
     * The BaselineOffset property provides an adjustment to baseline offset
     */
    public $BaselineOffset;

    /**
     * Reads the attached property from the given element
     * @param \Avalonia\Controls\Control $control The element to which to read the attached property.
     * @return float
     */
    public static function GetBaselineOffset($control) {}

    /**
     * Writes the attached property BaselineOffset to the given element.
     * @param \Avalonia\Controls\Control $control The element to which to write the attached property.
     * @param float $value The property value to set
     * @return void
     */
    public static function SetBaselineOffset($control, $value) {}

    /**
     * Reads the attached property from the given element
     * @param \Avalonia\Controls\Control $control The element to which to read the attached property.
     * @return \Avalonia\Media\TextAlignment
     */
    public static function GetTextAlignment($control) {}

    /**
     * Writes the attached property BaselineOffset to the given element.
     * @param \Avalonia\Controls\Control $control The element to which to write the attached property.
     * @param \Avalonia\Media\TextAlignment $alignment The property value to set
     * @return void
     */
    public static function SetTextAlignment($control, $alignment) {}

    /**
     * Reads the attached property from the given element
     * @param \Avalonia\Controls\Control $control The element to which to read the attached property.
     * @return \Avalonia\Media\TextWrapping
     */
    public static function GetTextWrapping($control) {}

    /**
     * Writes the attached property BaselineOffset to the given element.
     * @param \Avalonia\Controls\Control $control The element to which to write the attached property.
     * @param \Avalonia\Media\TextWrapping $wrapping The property value to set
     * @return void
     */
    public static function SetTextWrapping($control, $wrapping) {}

    /**
     * Reads the attached property from the given element
     * @param \Avalonia\Controls\Control $control The element to which to read the attached property.
     * @return \Avalonia\Media\TextTrimming
     */
    public static function GetTextTrimming($control) {}

    /**
     * Writes the attached property BaselineOffset to the given element.
     * @param \Avalonia\Controls\Control $control The element to which to write the attached property.
     * @param \Avalonia\Media\TextTrimming $trimming The property value to set
     * @return void
     */
    public static function SetTextTrimming($control, $trimming) {}

    /**
     * Reads the attached property from the given element
     * @param \Avalonia\Controls\Control $control The element to which to read the attached property.
     * @return float
     */
    public static function GetLineHeight($control) {}

    /**
     * Writes the attached property BaselineOffset to the given element.
     * @param \Avalonia\Controls\Control $control The element to which to write the attached property.
     * @param float $height The property value to set
     * @return void
     */
    public static function SetLineHeight($control, $height) {}

    /**
     * Reads the attached property from the given element
     * @param \Avalonia\Controls\Control $control The element to which to read the attached property.
     * @return float
     */
    public static function GetLetterSpacing($control) {}

    /**
     * Writes the attached property LetterSpacing to the given element.
     * @param \Avalonia\Controls\Control $control The element to which to write the attached property.
     * @param float $letterSpacing The property value to set
     * @return void
     */
    public static function SetLetterSpacing($control, $letterSpacing) {}

    /**
     * Reads the attached property from the given element
     * @param \Avalonia\Controls\Control $control The element to which to read the attached property.
     * @return int
     */
    public static function GetMaxLines($control) {}

    /**
     * Writes the attached property BaselineOffset to the given element.
     * @param \Avalonia\Controls\Control $control The element to which to write the attached property.
     * @param int $maxLines The property value to set
     * @return void
     */
    public static function SetMaxLines($control, $maxLines) {}

    /**
     * Renders the  to a drawing context.
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @return void
     */
    public function Render($context) {}

    /**
     * @return void
     */
    public function Invalidate() {}

}
