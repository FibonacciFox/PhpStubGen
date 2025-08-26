<?php
declare(strict_types=1);

namespace Avalonia\Controls\Presenters;

/**
 * Stub generated from .NET type Avalonia.Controls.Presenters.ContentPresenter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Presents a single item of data inside a  template.
 */
class ContentPresenter extends \Avalonia\Controls\Control
{
    /**
     * @var \Avalonia\Media\IBrush
     */
    public $Background;

    /**
     * @var \Avalonia\Media\BackgroundSizing
     */
    public $BackgroundSizing;

    /**
     * @var \Avalonia\Media\IBrush
     */
    public $BorderBrush;

    /**
     * @var \Avalonia\Thickness
     */
    public $BorderThickness;

    /**
     * @var \Avalonia\CornerRadius
     */
    public $CornerRadius;

    /**
     * @var \Avalonia\Media\BoxShadows
     */
    public $BoxShadow;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush used to paint the text.
     */
    public $Foreground;

    /**
     * @var \Avalonia\Media\FontFamily
     * Gets or sets the font family.
     */
    public $FontFamily;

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
     * @var \Avalonia\Media\TextAlignment
     * Gets or sets the text alignment
     */
    public $TextAlignment;

    /**
     * @var \Avalonia\Media\TextWrapping
     * Gets or sets the text wrapping
     */
    public $TextWrapping;

    /**
     * @var \Avalonia\Media\TextTrimming
     * Gets or sets the text trimming
     */
    public $TextTrimming;

    /**
     * @var float
     * Gets or sets the line height
     */
    public $LineHeight;

    /**
     * @var int
     * Gets or sets the max lines
     */
    public $MaxLines;

    /**
     * @var \Avalonia\Controls\Control
     * Gets the control displayed by the presenter.
     */
    public $Child;

    /**
     * @var \System\Object
     * Gets or sets the content to be displayed by the presenter.
     */
    public $Content;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the data template used to display the content of the control.
     */
    public $ContentTemplate;

    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     * Gets or sets the horizontal alignment of the content within the border the control.
     */
    public $HorizontalContentAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     * Gets or sets the vertical alignment of the content within the border of the control.
     */
    public $VerticalContentAlignment;

    /**
     * @var \Avalonia\Thickness
     * Gets or sets the space between the border and the  control.
     */
    public $Padding;

    /**
     * @var bool
     * Determine if  should use  in its style
     */
    public $RecognizesAccessKey;

    /**
     * @return void
     */
    public function ApplyTemplate() {}

    /**
     * Updates the  control based on the control's .
     * @return void
     */
    public function UpdateChild() {}

    /**
     * @param \Avalonia\Media\DrawingContext $context
     * @return void
     */
    public function Render($context) {}

}
