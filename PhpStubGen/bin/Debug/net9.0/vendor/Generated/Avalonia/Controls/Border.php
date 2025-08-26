<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Border
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control which decorates a child with a border and background.
 */
class Border extends \Avalonia\Controls\Decorator implements \Avalonia\VisualTree\IVisualWithRoundRectClip
{
    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush with which to paint the background.
     */
    public $Background;

    /**
     * @var \Avalonia\Media\BackgroundSizing
     * Gets or sets how the background is drawn relative to the border.
     */
    public $BackgroundSizing;

    /**
     * @var \Avalonia\Media\IBrush
     * Gets or sets a brush with which to paint the border.
     */
    public $BorderBrush;

    /**
     * @var \Avalonia\Thickness
     * Gets or sets the thickness of the border.
     */
    public $BorderThickness;

    /**
     * @var \Avalonia\CornerRadius
     * Gets or sets the radius of the border rounded corners.
     */
    public $CornerRadius;

    /**
     * @var \Avalonia\Media\BoxShadows
     * Gets or sets the box shadow effect parameters
     */
    public $BoxShadow;

    /**
     * @var \Avalonia\CornerRadius
     */
    public $ClipToBoundsRadius;

    /**
     * Renders the control.
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @return void
     */
    public function Render($context) {}

    /**
     * @return \Avalonia\CornerRadius
     */
    public function get_ClipToBoundsRadius() {}

}
