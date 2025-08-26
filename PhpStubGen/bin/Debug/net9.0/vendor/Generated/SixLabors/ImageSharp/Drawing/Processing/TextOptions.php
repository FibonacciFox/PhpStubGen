<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.TextOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Options for influencing text parts of the drawing functions.
 */
class TextOptions
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the text should be drawing with kerning enabled. Defaults to true;
     */
    public $ApplyKerning;

    /**
     * @var float
     * Gets or sets a value indicating the number of space widths a tab should lock to. Defaults to 4.
     */
    public $TabWidth;

    /**
     * @var float
     * Gets or sets a value, if greater than 0, indicating the width at which text should wrap. Defaults to 0.
     */
    public $WrapTextWidth;

    /**
     * @var float
     * Gets or sets a value indicating the DPI (Dots Per Inch) to render text along the X axis. Defaults to 72.
     */
    public $DpiX;

    /**
     * @var float
     * Gets or sets a value indicating the DPI (Dots Per Inch) to render text along the Y axis. Defaults to 72.
     */
    public $DpiY;

    /**
     * @var \SixLabors\Fonts\HorizontalAlignment
     * Gets or sets a value indicating how to align the text relative to the rendering space. If  is greater than zero it will align relative to the space defined by the location and width, if  equals zero, and thus wrapping disabled, then the alignment is relative to the drawing location. Defaults to .
     */
    public $HorizontalAlignment;

    /**
     * @var \SixLabors\Fonts\VerticalAlignment
     * Gets or sets a value indicating how to align the text relative to the rendering space. Defaults to .
     */
    public $VerticalAlignment;

    /**
     * @var bool
     * Gets or sets a value indicating whether we should render color(emoji) fonts. Defaults to true.
     */
    public $RenderColorFonts;

    /**
     * @return \SixLabors\ImageSharp\Drawing\Processing\TextOptions
     */
    public function DeepClone() {}

}
