<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.SessionUpdateTimestampHandlerInterface
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface SessionUpdateTimestampHandlerInterface
{
    /**
     * Update timestamp.
     * @param string $key
     * @param string $val
     * @return bool
     */
    public function updateTimestamp($key, $val);

    /**
     * Validate ID.
     * @param string $key
     * @return bool
     */
    public function validateId($key);

}
