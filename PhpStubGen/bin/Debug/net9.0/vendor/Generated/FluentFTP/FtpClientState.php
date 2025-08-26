<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpClientState
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class FtpClientState
{
    /**
     * These flags must be reset every time we connect, to allow for users to connect to different FTP servers with the same client object.
     * @return void
     */
    public function Reset() {}

    /**
     * These flags must be copied when we quickly clone the connection.
     * @param \FluentFTP\FtpClientState $original
     * @return void
     */
    public function CopyFrom($original) {}

}
