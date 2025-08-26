<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.FilesystemIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FilesystemIterator extends \Pchp\Library\Spl\DirectoryIterator
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $path
     * @param int $flags
     * @return void
     */
    public function __construct($ctx, $path, $flags = null) {}

    /**
     * @return int
     */
    public function getFlags() {}

    /**
     * @param int $flags
     * @return void
     */
    public function setFlags($flags) {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * @return bool
     */
    public function valid() {}

}
