<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpSslValidation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Event is fired when a SSL certificate needs to be validated
 */
class FtpSslValidation extends \System\MulticastDelegate
{
    /**
     * @param \FluentFTP\FtpClient $control
     * @param \FluentFTP\FtpSslValidationEventArgs $e
     * @return void
     */
    public function Invoke($control, $e) {}

    /**
     * @param \FluentFTP\FtpClient $control
     * @param \FluentFTP\FtpSslValidationEventArgs $e
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($control, $e, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
