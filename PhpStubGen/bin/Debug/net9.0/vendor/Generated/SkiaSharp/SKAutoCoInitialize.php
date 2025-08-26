<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKAutoCoInitialize
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Convenience class used to automatically initialize and uninitialize COM on supported platforms.
 */
class SKAutoCoInitialize implements \System\IDisposable
{
    /**
     * @var bool
     * Gets a value indicating whether COM is initialized or not.
     */
    public $Initialized;

    /**
     * Uninitializes COM.
     * @return void
     */
    public function Uninitialize() {}

    /**
     * Uninitializes COM.
     * @return void
     */
    public function Dispose() {}

}
