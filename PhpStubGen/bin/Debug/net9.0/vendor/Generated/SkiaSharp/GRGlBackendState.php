<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.GRGlBackendState
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Various flags for the  method when using a  backend.
 */
class GRGlBackendState
{
    public const int None = 0;
    public const int RenderTarget = 1;
    public const int TextureBinding = 2;
    public const int View = 4;
    public const int Blend = 8;
    public const int MSAAEnable = 16;
    public const int Vertex = 32;
    public const int Stencil = 64;
    public const int PixelStore = 128;
    public const int Program = 256;
    public const int FixedFunction = 512;
    public const int Misc = 1024;
    public const int PathRendering = 2048;
    public const int All = 65535;
}
