<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpResult
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Stores the result of a file transfer when UploadDirectory or DownloadDirectory is used.
 */
class FtpResult
{
    /**
     * @var string
     * Stores the absolute remote path of the current file being transferred.
     */
    public $RemotePath;

    /**
     * @var string
     * Stores the absolute local path of the current file being transferred.
     */
    public $LocalPath;

    /**
     * Convert this result to a FTP list item.
     * @param bool $useLocalPath
     * @return \FluentFTP\FtpListItem
     */
    public function ToListItem($useLocalPath) {}

    /**
     * @return string
     */
    public function ToString() {}

}
