<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.IStreamGeometryImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the platform-specific interface for a .
 */
interface IStreamGeometryImpl extends \Avalonia\Platform\IGeometryImpl
{
    /**
     * Clones the geometry.
     * @return \Avalonia\Platform\IStreamGeometryImpl A cloned geometry.
     */
    public function Clone();

    /**
     * Opens the geometry to start defining it.
     * @return \Avalonia\Platform\IStreamGeometryContextImpl An  which can be used to define the geometry.
     */
    public function Open();

}
