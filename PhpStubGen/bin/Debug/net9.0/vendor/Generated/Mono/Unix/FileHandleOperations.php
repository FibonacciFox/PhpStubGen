<?php
declare(strict_types=1);

namespace Mono\Unix;

/**
 * Stub generated from .NET type Mono.Unix.FileHandleOperations
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FileHandleOperations
{
    /**
     * @method void AdviseFileAccessPattern(int $fd, \Mono\Unix\FileAccessPattern $pattern, int $offset, int $len)
     * @method void AdviseFileAccessPattern(\System\IO\FileStream $file, \Mono\Unix\FileAccessPattern $pattern, int $offset, int $len)
     * @method void AdviseFileAccessPattern(\System\IO\FileStream $file, \Mono\Unix\FileAccessPattern $pattern)
     * @method void AdviseFileAccessPattern(\Mono\Unix\UnixStream $stream, \Mono\Unix\FileAccessPattern $pattern, int $offset, int $len)
     * @method void AdviseFileAccessPattern(\Mono\Unix\UnixStream $stream, \Mono\Unix\FileAccessPattern $pattern)
     */
    /**
     * @param int $fd
     * @param \Mono\Unix\FileAccessPattern $pattern
     * @return void
     */
    public static function AdviseFileAccessPattern($fd, $pattern) {}

}
