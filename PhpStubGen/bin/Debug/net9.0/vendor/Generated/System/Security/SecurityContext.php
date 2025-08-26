<?php
declare(strict_types=1);

namespace System\Security;

/**
 * Stub generated from .NET type System.Security.SecurityContext
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates and propagates all security-related data for execution contexts transferred across threads. This class cannot be inherited.
 */
class SecurityContext implements \System\IDisposable
{
    /**
     * Captures the security context for the current thread.
     * @return \System\Security\SecurityContext The security context for the current thread.
     */
    public static function Capture() {}

    /**
     * Creates a copy of the current security context.
     * @return \System\Security\SecurityContext The security context for the current thread.
     */
    public function CreateCopy() {}

    /**
     * Releases all resources used by the current instance of the  class.
     * @return void
     */
    public function Dispose() {}

    /**
     * Determines whether the flow of the security context has been suppressed.
     * @return bool if the flow has been suppressed; otherwise, .
     */
    public static function IsFlowSuppressed() {}

    /**
     * Determines whether the flow of the Windows identity portion of the current security context has been suppressed.
     * @return bool if the flow has been suppressed; otherwise, .
     */
    public static function IsWindowsIdentityFlowSuppressed() {}

    /**
     * Restores the flow of the security context across asynchronous threads.
     * @return void
     */
    public static function RestoreFlow() {}

    /**
     * Runs the specified method in the specified security context on the current thread.
     * @param \System\Security\SecurityContext $securityContext The security context to set.
     * @param \System\Threading\ContextCallback $callback The delegate that represents the method to run in the specified security context.
     * @param \System\Object $state The object to pass to the callback method.
     * @return void
     */
    public static function Run($securityContext, $callback, $state) {}

    /**
     * Suppresses the flow of the security context across asynchronous threads.
     * @return \System\Threading\AsyncFlowControl An  structure for restoring the flow.
     */
    public static function SuppressFlow() {}

    /**
     * Suppresses the flow of the Windows identity portion of the current security context across asynchronous threads.
     * @return \System\Threading\AsyncFlowControl A structure for restoring the flow.
     */
    public static function SuppressFlowWindowsIdentity() {}

}
