<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPlatformIconLoader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPlatformIconLoader
{
    /**
     * @param string $fileName
     * @return \Avalonia\Platform\IWindowIconImpl
     */
    public function LoadIcon($fileName);

    /**
     * @method \Avalonia\Platform\IWindowIconImpl LoadIcon(\System\IO\Stream $stream)
     * @method \Avalonia\Platform\IWindowIconImpl LoadIcon(\Avalonia\Platform\IBitmapImpl $bitmap)
     */
}
