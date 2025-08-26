<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Egl;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Egl.EglContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class EglContext implements \Avalonia\OpenGL\IGlContext
{
    /**
     * @var \System\IntPtr
     */
    public $Context;

    /**
     * @var \Avalonia\OpenGL\Egl\EglSurface
     */
    public $OffscreenSurface;

    /**
     * @var \Avalonia\OpenGL\GlVersion
     */
    public $Version;

    /**
     * @var \Avalonia\OpenGL\GlInterface
     */
    public $GlInterface;

    /**
     * @var int
     */
    public $SampleCount;

    /**
     * @var int
     */
    public $StencilSize;

    /**
     * @var \Avalonia\OpenGL\Egl\EglDisplay
     */
    public $Display;

    /**
     * @var \Avalonia\OpenGL\Egl\EglInterface
     */
    public $EglInterface;

    /**
     * @var bool
     */
    public $IsLost;

    /**
     * @var bool
     */
    public $CanCreateSharedContext;

    /**
     * @var bool
     */
    public $IsCurrent;

    /**
     * @method \System\IDisposable MakeCurrent(\Avalonia\OpenGL\Egl\EglSurface $surface)
     */
    /**
     * @return \System\IDisposable
     */
    public function MakeCurrent() {}

    /**
     * @return void
     */
    public function NotifyContextLost() {}

    /**
     * @return \System\IDisposable
     */
    public function EnsureCurrent() {}

    /**
     * @return \System\IDisposable
     */
    public function EnsureLocked() {}

    /**
     * @param \Avalonia\OpenGL\IGlContext $context
     * @return bool
     */
    public function IsSharedWith($context) {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Type $featureType
     * @return \System\Object
     */
    public function TryGetFeature($featureType) {}

    /**
     * @return \Avalonia\OpenGL\GlVersion
     */
    public function get_Version() {}

    /**
     * @return \Avalonia\OpenGL\GlInterface
     */
    public function get_GlInterface() {}

    /**
     * @return int
     */
    public function get_SampleCount() {}

    /**
     * @return int
     */
    public function get_StencilSize() {}

    /**
     * @return bool
     */
    public function get_CanCreateSharedContext() {}

}
