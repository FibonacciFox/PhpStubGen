<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpSocketStreamSslValidation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Event fired if a bad SSL certificate is encountered. This even is used internally; if you don't have a specific reason for using it you are probably looking for FtpSslValidation.
 */
class FtpSocketStreamSslValidation extends \System\MulticastDelegate
{
    /**
     * @param \FluentFTP\FtpSocketStream $stream
     * @param \FluentFTP\FtpSslValidationEventArgs $e
     * @return void
     */
    public function Invoke($stream, $e) {}

    /**
     * @param \FluentFTP\FtpSocketStream $stream
     * @param \FluentFTP\FtpSslValidationEventArgs $e
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($stream, $e, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
