<?php
declare(strict_types=1);

namespace System\Security\Permissions;

/**
 * Stub generated from .NET type System.Security.Permissions.PublisherIdentityPermissionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows security actions for  to be applied to code using declarative security. This class cannot be inherited.
 */
class PublisherIdentityPermissionAttribute extends \System\Security\Permissions\CodeAccessSecurityAttribute
{
    /**
     * @var string
     * Gets or sets a certification file containing an Authenticode X.509v3 certificate.
     */
    public $CertFile;

    /**
     * @var string
     * Gets or sets a signed file from which to extract an Authenticode X.509v3 certificate.
     */
    public $SignedFile;

    /**
     * @var string
     * Gets or sets an Authenticode X.509v3 certificate that identifies the publisher of the calling code.
     */
    public $X509Certificate;

    /**
     * Creates and returns a new instance of .
     * @return \System\Security\IPermission A  that corresponds to this attribute.
     */
    public function CreatePermission() {}

}
