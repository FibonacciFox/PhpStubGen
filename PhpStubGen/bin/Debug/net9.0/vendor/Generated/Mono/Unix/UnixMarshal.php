<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.UnixMarshal
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class UnixMarshal
{
    /**
     * @method string PtrToString(\System\IntPtr $p, \System\Text\Encoding $encoding)
     * @method array PtrToStringArray(\System\IntPtr $stringArray, \System\Text\Encoding $encoding)
     * @method array PtrToStringArray(int $count, \System\IntPtr $stringArray)
     * @method array PtrToStringArray(int $count, \System\IntPtr $stringArray, \System\Text\Encoding $encoding)
     * @method \System\IntPtr StringToHeap(string $s, \System\Text\Encoding $encoding)
     * @method \System\IntPtr StringToHeap(string $s, int $index, int $count)
     * @method \System\IntPtr StringToHeap(string $s, int $index, int $count, \System\Text\Encoding $encoding)
     */
    /**
     * @param \Mono\Unix\Native\Errno $errno
     * @return string
     */
    public static function GetErrorDescription($errno) {}

    /**
     * @param int $size
     * @return \System\IntPtr
     */
    public static function AllocHeap($size) {}

    /**
     * @param \System\IntPtr $ptr
     * @param int $size
     * @return \System\IntPtr
     */
    public static function ReAllocHeap($ptr, $size) {}

    /**
     * @param \System\IntPtr $ptr
     * @return void
     */
    public static function FreeHeap($ptr) {}

    /**
     * @param \System\IntPtr $p
     * @return string
     */
    public static function PtrToStringUnix($p) {}

    /**
     * @param \System\IntPtr $p
     * @return string
     */
    public static function PtrToString($p) {}

    /**
     * @param \System\IntPtr $stringArray
     * @return array
     */
    public static function PtrToStringArray($stringArray) {}

    /**
     * @param string $s
     * @return \System\IntPtr
     */
    public static function StringToHeap($s) {}

    /**
     * @param int $r
     * @return bool
     */
    public static function ShouldRetrySyscall($r) {}

    /**
     * @param \Mono\Unix\Native\Errno $errno
     * @return void
     */
    public static function ThrowExceptionForError($errno) {}

    /**
     * @return void
     */
    public static function ThrowExceptionForLastError() {}

    /**
     * @param int $retval
     * @param \Mono\Unix\Native\Errno $errno
     * @return void
     */
    public static function ThrowExceptionForErrorIf($retval, $errno) {}

    /**
     * @param int $retval
     * @return void
     */
    public static function ThrowExceptionForLastErrorIf($retval) {}

}
