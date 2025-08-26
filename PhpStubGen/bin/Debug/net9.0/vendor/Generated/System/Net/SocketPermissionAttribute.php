<?php
declare(strict_types=1);

namespace System\Net;

/**
 * Stub generated from .NET type System.Net.SocketPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies security actions to control  connections. This class cannot be inherited.
 */
class SocketPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the network access method that is allowed by this .
     */
    public $Access;

    /**
     * @var string
     * Gets or sets the DNS host name or IP address that is specified by this .
     */
    public $Host;

    /**
     * @var string
     * Gets or sets the port number that is associated with this .
     */
    public $Port;

    /**
     * @var string
     * Gets or sets the  that is specified by this .
     */
    public $Transport;

    /**
     * Creates and returns a new instance of the  class.
     * @return \System\Security\IPermission An instance of the  class that corresponds to the security declaration.
     */
    public function CreatePermission() {}

}
