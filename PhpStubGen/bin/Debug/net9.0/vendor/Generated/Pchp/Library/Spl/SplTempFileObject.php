<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplTempFileObject
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The SplTempFileObject class offers an object-oriented interface for a temporary file.
 */
class SplTempFileObject extends \Pchp\Library\Spl\SplFileObject
{
    /**
     * Construct a new temporary file object.
     * @param int $max_memory The maximum amount of memory (in bytes, default is 2 MB) for the temporary file to use. If the temporary file exceeds this size, it will be moved to a file in the system's temp directory. If max_memory is negative, only memory will be used. If max_memory is zero, no memory will be used.
     * @return void
     */
    public function __construct($max_memory = null) {}

    /**
     * @return string
     */
    public function getExtension() {}

    /**
     * @return string
     */
    public function getFilename() {}

    /**
     * @return string
     */
    public function getPath() {}

    /**
     * @return string
     */
    public function getPathname() {}

    /**
     * @return string
     */
    public function getRealPath() {}

    /**
     * @return bool
     */
    public function isDir() {}

    /**
     * @return bool
     */
    public function isFile() {}

}
