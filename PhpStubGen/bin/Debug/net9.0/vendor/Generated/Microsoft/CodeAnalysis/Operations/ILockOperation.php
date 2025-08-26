<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ILockOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  of operations that are executed while holding a lock onto the .  Current usage: (1) C# lock statement. (2) VB SyncLock statement.
 */
interface ILockOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $LockedValue Operation producing a value to be locked.
     * @property \Microsoft\CodeAnalysis\IOperation $Body Body of the lock, to be executed while holding the lock.
     */
}
