<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.TemplatedControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A lookless control whose visual appearance is defined by its .
 */
class TemplatedControl extends \Avalonia\Controls\Control
{
    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the brush used to draw the control's background.
     */
    public $Background;

    /**
     * @var \Avalonia\Media\BackgroundSizing
     * Gets or sets how the control's background is drawn relative to the control's border.
     */
    public $BackgroundSizing;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets the brush used to draw the control's border.
     */
    public $BorderBrush;

    /**
     * @var \Avalonia\Thickness
     * Gets or sets the thickness of the control's border.
     */
    public $BorderThickness;

    /**
     * @var \Avalonia\CornerRadius
     * Gets or sets the radius of the border rounded corners.
     */
    public $CornerRadius;

    /**
     * @var \Avalonia\Media\FontFamily
     * Gets or sets the font family used to draw the control's text.
     */
    public $FontFamily;

    /**
     * @var \Avalonia\Media\FontFeatureCollection
     * Gets or sets the font features turned on/off.
     */
    public $FontFeatures;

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
     * @var \Avalonia\Thickness
     * Gets or sets the padding placed between the border of the control and its content.
     */
    public $Padding;

    /**
     * @var \Avalonia\Controls\Templates\IControlTemplate
     * Gets or sets the template that defines the control's appearance.
     */
    public $Template;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the control's template is applied.
     * Use: $hook = $this->TemplateApplied->add(callable $callback);
     */
    public $TemplateApplied;

    /**
     * Gets the value of the IsTemplateFocusTargetProperty attached property on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return bool The property value.
     */
    public static function GetIsTemplateFocusTarget($control) {}

    /**
     * Sets the value of the IsTemplateFocusTargetProperty attached property on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param bool $value The property value.
     * @return void
     */
    public static function SetIsTemplateFocusTarget($control, $value) {}

    /**
     * @return void
     */
    public function ApplyTemplate() {}

}
