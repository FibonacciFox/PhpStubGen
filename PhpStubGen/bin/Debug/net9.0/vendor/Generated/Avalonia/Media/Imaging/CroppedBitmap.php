<?php
declare(strict_types=1);

namespace Avalonia\Media\Imaging;

/**
 * Stub generated from .NET type Avalonia.Media.Imaging.CroppedBitmap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Crops a Bitmap.
 */
class CroppedBitmap extends \Avalonia\AvaloniaObject implements \Avalonia\Media\IImage, \Avalonia\Media\IAffectsRender, \System\IDisposable
{
    /**
     * @var \Avalonia\Media\IImage
     * Gets or sets the source for the bitmap.
     */
    public $Source;

    /**
     * @var \Avalonia\PixelRect
     * Gets or sets the rectangular area that the bitmap is cropped to.
     */
    public $SourceRect;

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
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \Avalonia\Media\DrawingContext $context
     * @param \Avalonia\Rect $sourceRect
     * @param \Avalonia\Rect $destRect
     * @return void
     */
    public function Draw($context, $sourceRect, $destRect) {}

    /**
     * @return \Avalonia\Size
     */
    public function get_Size() {}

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
