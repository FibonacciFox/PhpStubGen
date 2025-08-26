<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.ISecurityEncodable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ISecurityEncodable
{
    /**
     * @param \System\Security\SecurityElement $e
     * @return void
     */
    public function FromXml($e);

    /**
     * @return \System\Security\SecurityElement
     */
    public function ToXml();

}
