<?php
declare(strict_types=1);

namespace Avalonia\OpenGL\Controls;

/**
 * Stub generated from .NET type Avalonia.OpenGL.Controls.OpenGlControlBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for controls that render using OpenGL. Provides infrastructure for OpenGL context management, surface creation, and rendering lifecycle.
 */
abstract class OpenGlControlBase extends \Avalonia\Controls\Control
{
    /**
     * @return void
     */
    public function InvalidateVisual() {}

    /**
     * Requests that the control be rendered on the next frame.
     * @return void
     */
    public function RequestNextFrameRendering() {}

}
