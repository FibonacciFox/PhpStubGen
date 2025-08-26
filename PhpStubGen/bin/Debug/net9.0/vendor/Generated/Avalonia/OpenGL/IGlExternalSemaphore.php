<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.IGlExternalSemaphore
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGlExternalSemaphore extends \System\IDisposable
{
    /**
     * @param \Avalonia\OpenGL\IGlExternalImageTexture $texture
     * @return void
     */
    public function WaitSemaphore($texture);

    /**
     * @param \Avalonia\OpenGL\IGlExternalImageTexture $texture
     * @return void
     */
    public function SignalSemaphore($texture);

}
