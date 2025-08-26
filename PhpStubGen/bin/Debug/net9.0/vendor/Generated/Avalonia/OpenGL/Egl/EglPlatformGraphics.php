<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Egl;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Egl.EglPlatformGraphics
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EglPlatformGraphics implements \Avalonia\Platform\IPlatformGraphics
{
    /**
     * @var bool
     */
    public $UsesSharedContext;

    /**
     * @return \Avalonia\Platform\IPlatformGraphicsContext
     */
    public function CreateContext() {}

    /**
     * @return \Avalonia\Platform\IPlatformGraphicsContext
     */
    public function GetSharedContext() {}

    /**
     * @return \Avalonia\OpenGL\Egl\EglPlatformGraphics
     */
    public static function TryCreate() {}

    /**
     * @return bool
     */
    public function get_UsesSharedContext() {}

}
