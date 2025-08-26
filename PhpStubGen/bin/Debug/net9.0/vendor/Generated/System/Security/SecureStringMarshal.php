<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.SecureStringMarshal
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SecureStringMarshal
{
    /**
     * @param \System\Security\SecureString $s
     * @return \System\IntPtr
     */
    public static function SecureStringToCoTaskMemAnsi($s) {}

    /**
     * @param \System\Security\SecureString $s
     * @return \System\IntPtr
     */
    public static function SecureStringToGlobalAllocAnsi($s) {}

    /**
     * @param \System\Security\SecureString $s
     * @return \System\IntPtr
     */
    public static function SecureStringToCoTaskMemUnicode($s) {}

    /**
     * @param \System\Security\SecureString $s
     * @return \System\IntPtr
     */
    public static function SecureStringToGlobalAllocUnicode($s) {}

}
