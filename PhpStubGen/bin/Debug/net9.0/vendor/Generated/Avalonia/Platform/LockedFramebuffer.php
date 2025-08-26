<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.LockedFramebuffer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class LockedFramebuffer implements \Avalonia\Platform\ILockedFramebuffer
{
    /**
     * @var \System\IntPtr
     */
    public $Address;

    /**
     * @var \Avalonia\PixelSize
     */
    public $Size;

    /**
     * @var int
     */
    public $RowBytes;

    /**
     * @var \Avalonia\Vector
     */
    public $Dpi;

    /**
     * @var \Avalonia\Platform\PixelFormat
     */
    public $Format;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \System\IntPtr
     */
    public function get_Address() {}

    /**
     * @return \Avalonia\PixelSize
     */
    public function get_Size() {}

    /**
     * @return int
     */
    public function get_RowBytes() {}

    /**
     * @return \Avalonia\Vector
     */
    public function get_Dpi() {}

    /**
     * @return \Avalonia\Platform\PixelFormat
     */
    public function get_Format() {}

}
