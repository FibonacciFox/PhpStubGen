<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpProxyProfile
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Connection profile for a proxy connection.
 */
class FtpProxyProfile
{
    /**
     * @var string
     * Proxy server host name. Mandatory.
     */
    public $ProxyHost;

    /**
     * @var int
     * Proxy server port. Mandatory.
     */
    public $ProxyPort;

    /**
     * @var \System\Net\NetworkCredential
     * Proxy server login credentials. Mandatory if your proxy needs authentication, leave it blank otherwise.
     */
    public $ProxyCredentials;

    /**
     * @var string
     * FTP server host name. Optional. You can either set it here or set `ftpClient.Host` later on.
     */
    public $FtpHost;

    /**
     * @var int
     * FTP server port. Optional. You can either set it here or set `ftpClient.Port` later on.
     */
    public $FtpPort;

    /**
     * @var \System\Net\NetworkCredential
     * FTP server login credentials. Optional. You can either set it here or set `ftpClient.Credentials` later on.
     */
    public $FtpCredentials;

}
