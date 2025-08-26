<?php
declare(strict_types=1);

namespace Avalonia\Controls\Documents;

/**
 * Stub generated from .NET type Avalonia.Controls.Documents.TextElement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * TextElement is an  base class for content in text based controls. TextElements span other content, applying property values or providing structural information.
 */
abstract class TextElement extends \Avalonia\StyledElement
{
    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush used to paint the control's background.
     */
    public $Background;

    /**
     * @var \Avalonia\Media\FontFamily
     * Gets or sets the font family.
     */
    public $FontFamily;

    /**
     * @var \Avalonia\Media\FontFeatureCollection
     * Gets or sets the font features.
     */
    public $FontFeatures;

    /**
     * @var float
     * Gets or sets the font size.
     */
    public $FontSize;

    /**
     * @var \Avalonia\Media\FontStyle
     * Gets or sets the font style.
     */
    public $FontStyle;

    /**
     * @var \Avalonia\Media\FontWeight
     * Gets or sets the font weight.
     */
    public $FontWeight;

    /**
     * @var \Avalonia\Media\FontStretch
     * Gets or sets the font stretch.
     */
    public $FontStretch;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush used to paint the text.
     */
    public $Foreground;

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return \Avalonia\Media\FontFamily The font family.
     */
    public static function GetFontFamily($control) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param \Avalonia\Media\FontFamily $value The property value to set.
     * @return void
     */
    public static function SetFontFamily($control, $value) {}

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return \Avalonia\Media\FontFeatureCollection The font family.
     */
    public static function GetFontFeatures($control) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param \Avalonia\Media\FontFeatureCollection $value The property value to set.
     * @return void
     */
    public static function SetFontFeatures($control, $value) {}

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return float The font size.
     */
    public static function GetFontSize($control) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param float $value The property value to set.
     * @return void
     */
    public static function SetFontSize($control, $value) {}

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return \Avalonia\Media\FontStyle The font style.
     */
    public static function GetFontStyle($control) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param \Avalonia\Media\FontStyle $value The property value to set.
     * @return void
     */
    public static function SetFontStyle($control, $value) {}

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return \Avalonia\Media\FontWeight The font weight.
     */
    public static function GetFontWeight($control) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param \Avalonia\Media\FontWeight $value The property value to set.
     * @return void
     */
    public static function SetFontWeight($control, $value) {}

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return \Avalonia\Media\FontStretch The font stretch.
     */
    public static function GetFontStretch($control) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param \Avalonia\Media\FontStretch $value The property value to set.
     * @return void
     */
    public static function SetFontStretch($control, $value) {}

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return \Avalonia\Media\IBrush The foreground.
     */
    public static function GetForeground($control) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param \Avalonia\Media\IBrush $value The property value to set.
     * @return void
     */
    public static function SetForeground($control, $value) {}

}
