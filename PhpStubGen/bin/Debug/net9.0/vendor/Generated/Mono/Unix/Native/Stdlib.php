<?php
declare(strict_types=1);

namespace Mono\Unix\Native;

/**
 * Stub generated from .NET type Mono.Unix.Native.Stdlib
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Stdlib
{
    /**
     * @method int SetSignalAction(\Mono\Unix\Native\RealTimeSignum $rts, \Mono\Unix\Native\SignalAction $action)
     * @method int raise(\Mono\Unix\Native\RealTimeSignum $rts)
     * @method string tmpnam(\System\Text\StringBuilder $s)
     * @method int snprintf(\System\Text\StringBuilder $s, int $n, string $message)
     * @method \System\Text\StringBuilder fgets(\System\Text\StringBuilder $sb, int $size, \System\IntPtr $stream)
     * @method int fread(\System\IntPtr $ptr, int $size, int $nmemb, \System\IntPtr $stream)
     * @method int fread(array $ptr, int $size, int $nmemb, \System\IntPtr $stream)
     * @method int fwrite(\System\IntPtr $ptr, int $size, int $nmemb, \System\IntPtr $stream)
     * @method int fwrite(array $ptr, int $size, int $nmemb, \System\IntPtr $stream)
     */
    /**
     * @return \Mono\Unix\Native\Errno
     */
    public static function GetLastError() {}

    /**
     * @param \Mono\Unix\Native\Signum $signum
     * @param \Mono\Unix\Native\SignalHandler $handler
     * @return \Mono\Unix\Native\SignalHandler
     */
    public static function signal($signum, $handler) {}

    /**
     * @param \Mono\Unix\Native\Signum $signal
     * @param \Mono\Unix\Native\SignalAction $action
     * @return int
     */
    public static function SetSignalAction($signal, $action) {}

    /**
     * @param \Mono\Unix\Native\Signum $sig
     * @return int
     */
    public static function raise($sig) {}

    /**
     * @param string $filename
     * @return int
     */
    public static function remove($filename) {}

    /**
     * @param string $oldpath
     * @param string $newpath
     * @return int
     */
    public static function rename($oldpath, $newpath) {}

    /**
     * @return \System\IntPtr
     */
    public static function tmpfile() {}

    /**
     * @return string
     */
    public static function tmpnam() {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function fclose($stream) {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function fflush($stream) {}

    /**
     * @param string $path
     * @param string $mode
     * @return \System\IntPtr
     */
    public static function fopen($path, $mode) {}

    /**
     * @param string $path
     * @param string $mode
     * @param \System\IntPtr $stream
     * @return \System\IntPtr
     */
    public static function freopen($path, $mode, $stream) {}

    /**
     * @param \System\IntPtr $stream
     * @param \System\IntPtr $buf
     * @return int
     */
    public static function setbuf($stream, $buf) {}

    /**
     * @param \System\IntPtr $stream
     * @param \System\IntPtr $buf
     * @param int $mode
     * @param int $size
     * @return int
     */
    public static function setvbuf($stream, $buf, $mode, $size) {}

    /**
     * @param \System\IntPtr $stream
     * @param string $message
     * @return int
     */
    public static function fprintf($stream, $message) {}

    /**
     * @param string $message
     * @return int
     */
    public static function printf($message) {}

    /**
     * @param \System\Text\StringBuilder $s
     * @param string $message
     * @return int
     */
    public static function snprintf($s, $message) {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function fgetc($stream) {}

    /**
     * @param \System\Text\StringBuilder $sb
     * @param \System\IntPtr $stream
     * @return \System\Text\StringBuilder
     */
    public static function fgets($sb, $stream) {}

    /**
     * @param int $c
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function fputc($c, $stream) {}

    /**
     * @param string $s
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function fputs($s, $stream) {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function getc($stream) {}

    /**
     * @return int
     */
    public static function getchar() {}

    /**
     * @param int $c
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function putc($c, $stream) {}

    /**
     * @param int $c
     * @return int
     */
    public static function putchar($c) {}

    /**
     * @param string $s
     * @return int
     */
    public static function puts($s) {}

    /**
     * @param int $c
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function ungetc($c, $stream) {}

    /**
     * @param array $ptr
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function fread($ptr, $stream) {}

    /**
     * @param array $ptr
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function fwrite($ptr, $stream) {}

    /**
     * @param \System\IntPtr $stream
     * @param \Mono\Unix\Native\FilePosition $pos
     * @return int
     */
    public static function fgetpos($stream, $pos) {}

    /**
     * @param \System\IntPtr $stream
     * @param int $offset
     * @param \Mono\Unix\Native\SeekFlags $origin
     * @return int
     */
    public static function fseek($stream, $offset, $origin) {}

    /**
     * @param \System\IntPtr $stream
     * @param \Mono\Unix\Native\FilePosition $pos
     * @return int
     */
    public static function fsetpos($stream, $pos) {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function ftell($stream) {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function rewind($stream) {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function clearerr($stream) {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function feof($stream) {}

    /**
     * @param \System\IntPtr $stream
     * @return int
     */
    public static function ferror($stream) {}

    /**
     * @param string $s
     * @return int
     */
    public static function perror($s) {}

    /**
     * @return int
     */
    public static function rand() {}

    /**
     * @param int $seed
     * @return void
     */
    public static function srand($seed) {}

    /**
     * @param int $nmemb
     * @param int $size
     * @return \System\IntPtr
     */
    public static function calloc($nmemb, $size) {}

    /**
     * @param \System\IntPtr $ptr
     * @return void
     */
    public static function free($ptr) {}

    /**
     * @param int $size
     * @return \System\IntPtr
     */
    public static function malloc($size) {}

    /**
     * @param \System\IntPtr $ptr
     * @param int $size
     * @return \System\IntPtr
     */
    public static function realloc($ptr, $size) {}

    /**
     * @return void
     */
    public static function abort() {}

    /**
     * @param int $status
     * @return void
     */
    public static function exit($status) {}

    /**
     * @param int $status
     * @return void
     */
    public static function _Exit($status) {}

    /**
     * @param string $name
     * @return string
     */
    public static function getenv($name) {}

    /**
     * @param string $string
     * @return int
     */
    public static function system($string) {}

    /**
     * @param \Mono\Unix\Native\Errno $errnum
     * @return string
     */
    public static function strerror($errnum) {}

    /**
     * @param \System\IntPtr $s
     * @return int
     */
    public static function strlen($s) {}

}
