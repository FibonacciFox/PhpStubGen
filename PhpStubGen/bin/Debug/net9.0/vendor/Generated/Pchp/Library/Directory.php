<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Directory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * User-like class encapsulating enumeration of a Directory. Uses the PhpDirectory implementation upon PhpWrapper streams.
 */
class Directory
{
    /**
     * Read next directory entry.
     * @param \Pchp\Core\PhpResource $handle
     * @return string Filename of a contained file (including . and ..).
     */
    public function read($handle = null) {}

    /**
     * Restart the directory listing.
     * @param \Pchp\Core\PhpResource $handle
     * @return void
     */
    public function rewind($handle = null) {}

    /**
     * Finish the directory listing.
     * @param \Pchp\Core\PhpResource $handle
     * @return void
     */
    public function close($handle = null) {}

}
