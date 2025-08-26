<?php
declare(strict_types=1);

namespace System\Net;

/**
 * Stub generated from .NET type System.Net.WebPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Specifies permission to access Internet resources. This class cannot be inherited.
 */
class WebPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets the URI string accepted by the current .
     */
    public $Accept;

    /**
     * @var string
     * Gets or sets a regular expression pattern that describes the URI accepted by the current .
     */
    public $AcceptPattern;

    /**
     * @var string
     * Gets or sets the URI connection string controlled by the current .
     */
    public $Connect;

    /**
     * @var string
     * Gets or sets a regular expression pattern that describes the URI connection controlled by the current .
     */
    public $ConnectPattern;

    /**
     * Creates and returns a new instance of the  class.
     * @return \System\Security\IPermission A  corresponding to the security declaration.
     */
    public function CreatePermission() {}

}
