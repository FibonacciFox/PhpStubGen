<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Egl;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Egl.EglPlatformSurfaceRenderTargetBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class EglPlatformSurfaceRenderTargetBase implements \Avalonia\OpenGL\Surfaces\IGlPlatformSurfaceRenderTargetWithCorruptionInfo
{
    /**
     * @var bool
     */
    public $IsCorrupted;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \Avalonia\OpenGL\Surfaces\IGlPlatformSurfaceRenderingSession
     */
    public function BeginDraw() {}

    /**
     * @return \Avalonia\OpenGL\Surfaces\IGlPlatformSurfaceRenderingSession
     */
    public function BeginDrawCore() {}

    /**
     * @return bool
     */
    public function get_IsCorrupted() {}

}
