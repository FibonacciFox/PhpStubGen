<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.IDeviceContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDeviceContext extends \System\IDisposable
{
    /**
     * @return \System\IntPtr
     */
    public function GetHdc();

    /**
     * @return void
     */
    public function ReleaseHdc();

}
