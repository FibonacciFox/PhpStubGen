<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpSessionHandler
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A PHP session handler providing basic session operations.
 */
abstract class PhpSessionHandler
{
    /**
     * @var string
     * Name of PHP SID constant to be set when starting session.
     */
    public static $SID_Constant;

    /**
     * @var string
     * Gets this handler name.
     */
    public $HandlerName;

    /**
     * Gets or sets the session name.
     * @param \Pchp\Core\IHttpPhpContext $webctx
     * @return string
     */
    public function GetSessionName($webctx) {}

    /**
     * Gets or sets the session name.
     * @param \Pchp\Core\IHttpPhpContext $webctx
     * @param string $name
     * @return bool
     */
    public function SetSessionName($webctx, $name) {}

    /**
     * Called when starting a session, loads session data into an array.
     * @param \Pchp\Core\IHttpPhpContext $webctx Current web context.
     * @return \Pchp\Core\PhpArray
     */
    public function Load($webctx) {}

    /**
     * Stores the session array into the server session.
     * @param \Pchp\Core\IHttpPhpContext $webctx Current web context.
     * @param \Pchp\Core\PhpArray $session Session array.
     * @return bool
     */
    public function Persist($webctx, $session) {}

    /**
     * Frees the session. Next time a new (empty) sesison should be created.
     * @param \Pchp\Core\IHttpPhpContext $webctx Current web context.
     * @return void
     */
    public function Abandon($webctx) {}

    /**
     * Gets the session ID (SID constant).
     * @param \Pchp\Core\IHttpPhpContext $webctx
     * @return string
     */
    public function GetSessionId($webctx) {}

    /**
     * Sets the session ID (SID constant).
     * @param \Pchp\Core\IHttpPhpContext $webctx
     * @param string $newid
     * @return bool
     */
    public function SetSessionId($webctx, $newid) {}

    /**
     * Gets value indicating the sessions are configured and available to use.
     * @param \Pchp\Core\IHttpPhpContext $webctx
     * @return bool
     */
    public function IsEnabled($webctx) {}

    /**
     * Starts the session if it is not started yet.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IHttpPhpContext $webctx
     * @return bool
     */
    public function StartSession($ctx, $webctx) {}

    /**
     * Discard session array changes and finish session.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IHttpPhpContext $webctx
     * @return void
     */
    public function AbortSession($ctx, $webctx) {}

    /**
     * Closes the session and either persists the session data or abandons the session.
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\IHttpPhpContext $webctx
     * @param bool $abandon
     * @return void
     */
    public function CloseSession($ctx, $webctx, $abandon) {}

}
