<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpInvalidCertificateException
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exception is thrown when TLS/SSL encryption could not be negotiated by the FTP server.
 */
class FtpInvalidCertificateException extends \FluentFTP\FtpException
{
    /**
     * @var \System\Exception
     * AuthenticationException that caused this.
     */
    public $InnerException;

}
