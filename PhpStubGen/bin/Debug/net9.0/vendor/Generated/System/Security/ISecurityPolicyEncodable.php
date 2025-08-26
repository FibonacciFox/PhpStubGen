<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.ISecurityPolicyEncodable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Supports the methods that convert permission object state to and from an XML element representation.
 */
interface ISecurityPolicyEncodable
{
    /**
     * Reconstructs a security object with a specified state from an XML encoding.
     * @param \System\Security\SecurityElement $e The XML encoding to use to reconstruct the security object.
     * @param \System\Security\Policy\PolicyLevel $level The policy-level context to resolve named permission set references.
     * @return void
     */
    public function FromXml($e, $level);

    /**
     * Creates an XML encoding of the security object and its current state.
     * @param \System\Security\Policy\PolicyLevel $level The policy-level context to resolve named permission set references.
     * @return \System\Security\SecurityElement The root element of the XML representation of the policy object.
     */
    public function ToXml($level);

}
