<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.IOpenGlTextureSharingRenderInterfaceContextFeature
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IOpenGlTextureSharingRenderInterfaceContextFeature
{
    /**
     * @property bool $CanCreateSharedContext
     */
    /**
     * @param \Avalonia\OpenGL\IGlContext $context
     * @param \Avalonia\PixelSize $size
     * @return \Avalonia\OpenGL\ICompositionImportableOpenGlSharedTexture
     */
    public function CreateSharedTextureForComposition($context, $size);

}
