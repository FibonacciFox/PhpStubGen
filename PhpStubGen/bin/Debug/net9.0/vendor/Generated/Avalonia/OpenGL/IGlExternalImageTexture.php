<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.IGlExternalImageTexture
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IGlExternalImageTexture extends \System\IDisposable
{
    /**
     * @property int $TextureId
     * @property int $InternalFormat
     * @property \Avalonia\Platform\PlatformGraphicsExternalImageProperties $Properties
     */
    /**
     * @param int $key
     * @return void
     */
    public function AcquireKeyedMutex($key);

    /**
     * @param int $key
     * @return void
     */
    public function ReleaseKeyedMutex($key);

}
