<?php
declare(strict_types=1);

namespace SkiaSharp\Internals;

/**
 * Stub generated from .NET type SkiaSharp.Internals.IPlatformLock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * To be added.
 */
interface IPlatformLock
{
    /**
     * To be added.
     * @return void
     */
    public function EnterReadLock();

    /**
     * To be added.
     * @return void
     */
    public function ExitReadLock();

    /**
     * To be added.
     * @return void
     */
    public function EnterWriteLock();

    /**
     * To be added.
     * @return void
     */
    public function ExitWriteLock();

    /**
     * To be added.
     * @return void
     */
    public function EnterUpgradeableReadLock();

    /**
     * To be added.
     * @return void
     */
    public function ExitUpgradeableReadLock();

}
