<?php
declare(strict_types=1);

namespace SkiaSharp;

/**
 * Stub generated from .NET type SkiaSharp.SKAutoCanvasRestore
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Convenience class used to restore the canvas state in a using statement.
 */
class SKAutoCanvasRestore implements \System\IDisposable
{
    /**
     * Disposes the canvas restore point, restoring the state of the canvas (matrix, clip and draw filter) to the state it was when the object was created.This operation will not do anything if you had previously manually called the  method.
     * @return void
     */
    public function Dispose() {}

    /**
     * Restores the canvas restore point, restoring the state of the canvas (matrix, clip and draw filter) to the state it was when the object was creatd.
     * @return void
     */
    public function Restore() {}

}
