<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.GlBasicInfoInterface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GlBasicInfoInterface
{
    /**
     * @method string GetString(int $v, int $index)
     */
    /**
     * @param int $v
     * @return \System\IntPtr
     */
    public function GetStringNative($v) {}

    /**
     * @param int $v
     * @param int $v1
     * @return \System\IntPtr
     */
    public function GetStringiNative($v, $v1) {}

    /**
     * @return int
     */
    public function GetError() {}

    /**
     * @param int $v
     * @return string
     */
    public function GetString($v) {}

}
