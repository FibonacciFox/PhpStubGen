<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.SecurityState
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a base class for requesting the security status of an action from the  object.
 */
abstract class SecurityState
{
    /**
     * When overridden in a derived class, ensures that the state that is represented by  is available on the host.
     * @return void
     */
    public function EnsureState() {}

    /**
     * Gets a value that indicates whether the state for this implementation of the  class is available on the current host.
     * @return bool if the state is available; otherwise, .
     */
    public function IsStateAvailable() {}

}
