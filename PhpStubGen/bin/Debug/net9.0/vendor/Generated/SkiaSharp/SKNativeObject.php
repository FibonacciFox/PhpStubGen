<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKNativeObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a native object.
 */
abstract class SKNativeObject implements \System\IDisposable
{
    /**
     * @var \System\IntPtr
     * Gets or sets the handle to the underlying native object.
     */
    public $Handle;

    /**
     * Releases all resources used by this .
     * @return void
     */
    public function Dispose() {}

}
