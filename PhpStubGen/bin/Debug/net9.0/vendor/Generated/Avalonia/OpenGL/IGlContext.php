<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.IGlContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGlContext extends \Avalonia\Platform\IPlatformGraphicsContext
{
    /**
     * @property \Avalonia\OpenGL\GlVersion $Version
     * @property \Avalonia\OpenGL\GlInterface $GlInterface
     * @property int $SampleCount
     * @property int $StencilSize
     * @property bool $CanCreateSharedContext
     */
    /**
     * @return \System\IDisposable
     */
    public function MakeCurrent();

    /**
     * @param \Avalonia\OpenGL\IGlContext $context
     * @return bool
     */
    public function IsSharedWith($context);

}
