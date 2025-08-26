<?php
declare(strict_types=1);

namespace Avalonia\Rendering;

/**
 * Stub generated from .NET type Avalonia.Rendering.IVisualBrushInitialize
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Internal interface for initializing controls that are to be used as the visual in a .
 */
interface IVisualBrushInitialize
{
    /**
     * Ensures that the control is ready to use as the visual in a visual brush.
     * @return void
     */
    public function EnsureInitialized();

}
