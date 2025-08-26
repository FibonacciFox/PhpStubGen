<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpFxpSession
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Object that keeps track of an active FXP Connection between 2 FTP servers.
 */
class FtpFxpSession implements \System\IDisposable
{
    /**
     * @var bool
     * Gets a value indicating if this object has already been disposed.
     */
    public $IsDisposed;

    /**
     * Closes an FXP connection by disconnecting and disposing off the FTP clients that are cloned for this FXP connection. Manually created FTP clients are untouched.
     * @return void
     */
    public function Dispose() {}

}
