<?php
declare(strict_types=1);

namespace Avalonia\X11;

/**
 * Stub generated from .NET type Avalonia.X11.XEmbedPlug
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class XEmbedPlug implements \System\IDisposable
{
    /**
     * @var \System\IntPtr
     */
    public $Handle;

    /**
     * @var \System\Object
     */
    public $Content;

    /**
     * @var \Avalonia\Media\Color
     */
    public $BackgroundColor;

    /**
     * @var float
     */
    public $ScaleFactor;

    /**
     * @method \Avalonia\X11\XEmbedPlug Create(\System\IntPtr $embedderXid)
     */
    /**
     * @param \Avalonia\PixelSize $size
     * @return void
     */
    public function ProcessInteractiveResize($size) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \Avalonia\X11\XEmbedPlug
     */
    public static function Create() {}

}
