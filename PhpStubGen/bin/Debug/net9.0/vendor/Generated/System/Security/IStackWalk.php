<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.IStackWalk
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IStackWalk
{
    /**
     * @return void
     */
    public function Assert();

    /**
     * @return void
     */
    public function Demand();

    /**
     * @return void
     */
    public function Deny();

    /**
     * @return void
     */
    public function PermitOnly();

}
