<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.DrawingImage
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An  that uses a  for content.
 */
class DrawingImage extends \Avalonia\AvaloniaObject implements \Avalonia\Media\IImage, \Avalonia\Media\IAffectsRender
{
    /**
     * @var \Avalonia\Media\Drawing
     * Gets or sets the drawing content.
     */
    public $Drawing;

    /**
     * @var \Avalonia\Size
     */
    public $Size;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Invalidated->add(callable $callback);
     */
    public $Invalidated;

    /**
     * @return \Avalonia\Size
     */
    public function get_Size() {}

    /**
     * Draws the image to a .
     * @param \Avalonia\Media\DrawingContext $context The drawing context.
     * @param \Avalonia\Rect $sourceRect The rect in the image to draw.
     * @param \Avalonia\Rect $destRect The rect in the output to draw to.
     * @return void
     */
    public function Draw($context, $sourceRect, $destRect) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function add_Invalidated($value) {}

    /**
     * @param \System\EventHandler $value
     * @return void
     */
    public function remove_Invalidated($value) {}

}
