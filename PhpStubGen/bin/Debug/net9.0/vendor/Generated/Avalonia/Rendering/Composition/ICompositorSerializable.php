<?php
declare(strict_types=1);

namespace Avalonia\Rendering\Composition;

/**
 * Stub generated from .NET type Avalonia.Rendering.Composition.ICompositorSerializable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICompositorSerializable
{
    /**
     * @param \Avalonia\Rendering\Composition\Compositor $c
     * @return \Avalonia\Rendering\Composition\Server\SimpleServerObject
     */
    public function TryGetServer($c);

    /**
     * @param \Avalonia\Rendering\Composition\Compositor $c
     * @param \Avalonia\Rendering\Composition\Transport\BatchStreamWriter $writer
     * @return void
     */
    public function SerializeChanges($c, $writer);

}
