<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Image
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Displays a  image.
 */
class Image extends \Avalonia\Controls\Control
{
    /**
     * @var \Avalonia\Media\IImage
     * Gets or sets the image that will be displayed.
     */
    public $Source;

    /**
     * @var \Avalonia\Media\Imaging\BitmapBlendingMode
     * Gets or sets the blend mode for the image.
     */
    public $BlendMode;

    /**
     * @var \Avalonia\Media\Stretch
     * Gets or sets a value controlling how the image will be stretched.
     */
    public $Stretch;

    /**
     * @var \Avalonia\Media\StretchDirection
     * Gets or sets a value controlling in what direction the image will be stretched.
     */
    public $StretchDirection;

    /**
     * Renders the control.
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @return void
     */
    public function Render($context) {}

}
