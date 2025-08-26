<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpSslValidationEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Event args for the FtpSslValidationError delegate
 */
class FtpSslValidationEventArgs extends \System\EventArgs
{
    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Certificate
     * The certificate to be validated
     */
    public $Certificate;

    /**
     * @var \System\Security\Cryptography\X509Certificates\X509Chain
     * The certificate chain
     */
    public $Chain;

    /**
     * @var \System\Net\Security\SslPolicyErrors
     * Validation errors, if any.
     */
    public $PolicyErrors;

    /**
     * @var bool
     * Gets or sets a value indicating if this certificate should be accepted. The default value is false. If the certificate is not accepted, an AuthenticationException will be thrown.
     */
    public $Accept;

}
