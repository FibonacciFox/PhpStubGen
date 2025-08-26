<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IPlatformRenderInterfaceRegion
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPlatformRenderInterfaceRegion extends \System\IDisposable
{
    /**
     * @property bool $IsEmpty
     * @property \Avalonia\Platform\LtrbPixelRect $Bounds
     */
    /**
     * @param \Avalonia\Platform\LtrbPixelRect $rect
     * @return void
     */
    public function AddRect($rect);

    /**
     * @return void
     */
    public function Reset();

    /**
     * @param \Avalonia\Platform\LtrbRect $rect
     * @return bool
     */
    public function Intersects($rect);

    /**
     * @param \Avalonia\Point $pt
     * @return bool
     */
    public function Contains($pt);

}
