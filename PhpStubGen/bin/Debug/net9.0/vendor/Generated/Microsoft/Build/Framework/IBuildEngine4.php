<?php
declare(strict_types=1);

namespace Microsoft\Build\Framework;

/**
 * Stub generated from .NET type Microsoft.Build.Framework.IBuildEngine4
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * This interface extends IBuildEngine to provide a mechanism allowing tasks to share data between task invocations.
 */
interface IBuildEngine4 extends \Microsoft\Build\Framework\IBuildEngine3
{
    /**
     * Registers an object with the system that will be disposed of at some specified time in the future.
     * @param \System\Object $key The key used to retrieve the object.
     * @param \System\Object $obj The object to be held for later disposal.
     * @param \Microsoft\Build\Framework\RegisteredTaskObjectLifetime $lifetime The lifetime of the object.
     * @param bool $allowEarlyCollection The object may be disposed earlier that the requested time if MSBuild needs to reclaim memory.
     * @return void
     */
    public function RegisterTaskObject($key, $obj, $lifetime, $allowEarlyCollection);

    /**
     * Retrieves a previously registered task object stored with the specified key.
     * @param \System\Object $key The key used to retrieve the object.
     * @param \Microsoft\Build\Framework\RegisteredTaskObjectLifetime $lifetime The lifetime of the object.
     * @return \System\Object The registered object, or null is there is no object registered under that key or the object has been discarded through early collection.
     */
    public function GetRegisteredTaskObject($key, $lifetime);

    /**
     * Unregisters a previously-registered task object.
     * @param \System\Object $key The key used to retrieve the object.
     * @param \Microsoft\Build\Framework\RegisteredTaskObjectLifetime $lifetime The lifetime of the object.
     * @return \System\Object The registered object, or null is there is no object registered under that key or the object has been discarded through early collection.
     */
    public function UnregisterTaskObject($key, $lifetime);

}
