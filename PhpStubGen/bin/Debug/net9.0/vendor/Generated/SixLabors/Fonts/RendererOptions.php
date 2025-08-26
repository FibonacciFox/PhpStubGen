<?php
declare(strict_types=1);

namespace SixLabors\Fonts;

/**
 * Stub generated from .NET type SixLabors.Fonts.RendererOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The font style to render onto a peice of text.
 */
class RendererOptions
{
    /**
     * @var \SixLabors\Fonts\Font
     * Gets the font.
     */
    public $Font;

    /**
     * @var float
     * Gets or sets the width of the tab.
     */
    public $TabWidth;

    /**
     * @var bool
     * Gets or sets a value indicating whether [apply kerning].
     */
    public $ApplyKerning;

    /**
     * @var float
     * Gets or sets the the current X DPI to render/measure the text at.
     */
    public $DpiX;

    /**
     * @var float
     * Gets or sets the the current Ys DPI to render/measure the text at.
     */
    public $DpiY;

    /**
     * @var float
     * Gets or sets the width relative to the current DPI at which text will automatically wrap onto a newline
     */
    public $WrappingWidth;

    /**
     * @var \SixLabors\Fonts\HorizontalAlignment
     * Gets or sets the Horizontal alignment of the text.
     */
    public $HorizontalAlignment;

    /**
     * @var \SixLabors\Fonts\VerticalAlignment
     * Gets or sets the Vertical alignment of the text.
     */
    public $VerticalAlignment;

    /**
     * @var \System\Numerics\Vector2
     * Gets or sets the rendering origin.
     */
    public $Origin;

    /**
     * @var \SixLabors\Fonts\ColorFontSupport
     * Gets or sets a value indicating whether we enable various color font formats.
     */
    public $ColorFontSupport;

}
