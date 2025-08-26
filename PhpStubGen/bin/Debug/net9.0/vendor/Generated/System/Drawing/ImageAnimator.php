<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.ImageAnimator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ImageAnimator
{
    /**
     * @method void UpdateFrames(\System\Drawing\Image $image)
     */
    /**
     * @param \System\Drawing\Image $image
     * @param \System\EventHandler $onFrameChangedHandler
     * @return void
     */
    public static function Animate($image, $onFrameChangedHandler) {}

    /**
     * @param \System\Drawing\Image $image
     * @return bool
     */
    public static function CanAnimate($image) {}

    /**
     * @param \System\Drawing\Image $image
     * @param \System\EventHandler $onFrameChangedHandler
     * @return void
     */
    public static function StopAnimate($image, $onFrameChangedHandler) {}

    /**
     * @return void
     */
    public static function UpdateFrames() {}

}
