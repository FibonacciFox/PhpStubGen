<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IDrawingContextLayerWithRenderContextAffinityImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDrawingContextLayerWithRenderContextAffinityImpl extends \Avalonia\Platform\IDrawingContextLayerImpl
{
    /**
     * @property bool $HasRenderContextAffinity
     */
    /**
     * @return \Avalonia\Platform\IBitmapImpl
     */
    public function CreateNonAffinedSnapshot();

}
