<?php
declare(strict_types=1);

namespace FluentFTP\Servers;

/**
 * Stub generated from .NET type FluentFTP.Servers.FtpBaseServer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * The base class used for all FTP server specific support. You may extend this class to implement support for custom FTP servers.
 */
abstract class FtpBaseServer
{
    /**
     * Return the FtpServer enum value corresponding to your server, or Unknown if its a custom implementation.
     * @return \FluentFTP\FtpServer
     */
    public function ToEnum() {}

    /**
     * Return true if your server is detected by the given FTP server welcome message.
     * @param string $message
     * @return bool
     */
    public function DetectByWelcome($message) {}

    /**
     * Return true if your server is detected by the given SYST response message. Its a fallback method if the server did not send an identifying welcome message.
     * @param string $message
     * @return bool
     */
    public function DetectBySyst($message) {}

    /**
     * Detect if your FTP server supports the recursive LIST command (LIST -R). If you know for sure that this is supported, return true here.
     * @return bool
     */
    public function RecursiveList() {}

    /**
     * Return your FTP server's default capabilities. Used if your server does not broadcast its capabilities using the FEAT command.
     * @return array
     */
    public function DefaultCapabilities() {}

    /**
     * Return the default file listing parser to be used with your FTP server.
     * @return \FluentFTP\FtpParser
     */
    public function GetParser() {}

    /**
     * Perform server-specific delete directory commands here. Return true if you executed a server-specific command.
     * @param \FluentFTP\FtpClient $client
     * @param string $path
     * @param string $ftppath
     * @param bool $deleteContents
     * @param \FluentFTP\FtpListOption $options
     * @return bool
     */
    public function DeleteDirectory($client, $path, $ftppath, $deleteContents, $options) {}

    /**
     * Perform server-specific create directory commands here. Return true if you executed a server-specific command.
     * @param \FluentFTP\FtpClient $client
     * @param string $path
     * @param string $ftppath
     * @param bool $force
     * @return bool
     */
    public function CreateDirectory($client, $path, $ftppath, $force) {}

    /**
     * Perform server-specific post-connection commands here. Return true if you executed a server-specific command.
     * @param \FluentFTP\FtpClient $client
     * @return void
     */
    public function AfterConnected($client) {}

    /**
     * Perform server-specific post-connection commands here. Return true if you executed a server-specific command.
     * @param \FluentFTP\FtpClient $client
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function AfterConnectedAsync($client, $token) {}

    /**
     * Return true if your server requires custom handling of file size.
     * @return bool
     */
    public function IsCustomFileSize() {}

    /**
     * Perform server-specific file size fetching commands here. Return the file size in bytes.
     * @param \FluentFTP\FtpClient $client
     * @param string $path
     * @return int
     */
    public function GetFileSize($client, $path) {}

    /**
     * Check if the given path is a root directory on your FTP server. If you are unsure, return false.
     * @param \FluentFTP\FtpClient $client
     * @param string $path
     * @return bool
     */
    public function IsRoot($client, $path) {}

    /**
     * Skip reporting a parser error
     * @return bool
     */
    public function SkipParserErrorReport() {}

    /**
     * Always read to end of stream on a download If you are unsure, return false.
     * @param string $remotePath
     * @return bool
     */
    public function AlwaysReadToEnd($remotePath) {}

    /**
     * Return true if the path is an absolute path according to your server's convention.
     * @param string $path
     * @return bool
     */
    public function IsAbsolutePath($path) {}

    /**
     * Return true if your server requires custom handling of file size.
     * @return bool
     */
    public function IsCustomGetAbsolutePath() {}

    /**
     * Perform server-specific path modification here. Return the absolute path.
     * @param \FluentFTP\FtpClient $client
     * @param string $path
     * @return string
     */
    public function GetAbsolutePath($client, $path) {}

}
