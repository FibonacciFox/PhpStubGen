<?php
declare(strict_types=1);

namespace Avalonia\OpenGL;

/**
 * Stub generated from .NET type Avalonia.OpenGL.OpenGlException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class OpenGlException extends \System\Exception
{
    /**
     * @method \Avalonia\OpenGL\OpenGlException GetFormattedException(string $funcName, \Avalonia\OpenGL\GlInterface $gl)
     * @method \Avalonia\OpenGL\OpenGlException GetFormattedException(string $funcName, int $errorCode)
     */
    /**
     * @param string $funcName
     * @param \Avalonia\OpenGL\Egl\EglInterface $egl
     * @return \Avalonia\OpenGL\OpenGlException
     */
    public static function GetFormattedException($funcName, $egl) {}

    /**
     * @param string $funcName
     * @param int $errorCode
     * @return \Avalonia\OpenGL\OpenGlException
     */
    public static function GetFormattedEglException($funcName, $errorCode) {}

}
