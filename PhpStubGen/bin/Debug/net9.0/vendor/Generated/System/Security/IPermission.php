<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.IPermission
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IPermission extends \System\Security\ISecurityEncodable
{
    /**
     * @return \System\Security\IPermission
     */
    public function Copy();

    /**
     * @return void
     */
    public function Demand();

    /**
     * @param \System\Security\IPermission $target
     * @return \System\Security\IPermission
     */
    public function Intersect($target);

    /**
     * @param \System\Security\IPermission $target
     * @return bool
     */
    public function IsSubsetOf($target);

    /**
     * @param \System\Security\IPermission $target
     * @return \System\Security\IPermission
     */
    public function Union($target);

}
