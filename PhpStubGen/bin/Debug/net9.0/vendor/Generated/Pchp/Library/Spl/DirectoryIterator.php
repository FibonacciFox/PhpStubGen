<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.DirectoryIterator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DirectoryIterator extends \Pchp\Library\Spl\SplFileInfo implements \Pchp\Library\Spl\SeekableIterator
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param string $path
     * @return void
     */
    public function __construct($ctx, $path) {}

    /**
     * @return string
     */
    public function getPath() {}

    /**
     * @return bool
     */
    public function isDot() {}

    /**
     * @return string
     */
    public function __toString() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function current() {}

    /**
     * @return \Pchp\Core\PhpValue
     */
    public function key() {}

    /**
     * @return void
     */
    public function next() {}

    /**
     * @return void
     */
    public function rewind() {}

    /**
     * @param int $position
     * @return void
     */
    public function seek($position) {}

    /**
     * @return bool
     */
    public function valid() {}

}
