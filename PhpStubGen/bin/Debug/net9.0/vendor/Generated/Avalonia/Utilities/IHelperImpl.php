<?php
declare(strict_types=1);

namespace Avalonia\Utilities;

/**
 * Stub generated from .NET type Avalonia.Utilities.NonPumpingLockHelper.IHelperImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IHelperImpl
{
    /**
     * @param array $waitHandles
     * @param bool $waitAll
     * @param int $millisecondsTimeout
     * @return int
     */
    public function Wait($waitHandles, $waitAll, $millisecondsTimeout);

}
