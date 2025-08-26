<?php
declare(strict_types=1);

namespace SixLabors\ImageSharp\Drawing\Processing\Processors\Text;

/**
 * Stub generated from .NET type SixLabors.ImageSharp.Drawing.Processing.Processors.Text.DrawTextProcessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a processor to draw text on an .
 */
class DrawTextProcessor implements \SixLabors\ImageSharp\Processing\Processors\IImageProcessor
{
    /**
     * @var \SixLabors\ImageSharp\Drawing\Processing\IBrush
     * Gets the brush used to fill the glyphs.
     */
    public $Brush;

    /**
     * @var \SixLabors\ImageSharp\Drawing\Processing\TextGraphicsOptions
     * Gets the  defining blending modes and text-specific drawing settings.
     */
    public $Options;

    /**
     * @var string
     * Gets the text to draw.
     */
    public $Text;

    /**
     * @var \SixLabors\ImageSharp\Drawing\Processing\IPen
     * Gets the pen used for outlining the text, if Null then we will not outline
     */
    public $Pen;

    /**
     * @var \SixLabors\Fonts\Font
     * Gets the font used to render the text.
     */
    public $Font;

    /**
     * @var \SixLabors\ImageSharp\PointF
     * Gets the location to draw the text at.
     */
    public $Location;

}
