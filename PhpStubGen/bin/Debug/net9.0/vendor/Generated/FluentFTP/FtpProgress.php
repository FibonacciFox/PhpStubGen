<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpProgress
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Class to report FTP file transfer progress during upload or download of files
 */
class FtpProgress
{
    /**
     * @var float
     * A value between 0-100 indicating percentage complete, or -1 for indeterminate. Used to track the progress of an individual file transfer.
     */
    public $Progress;

    /**
     * @var int
     * A value indicating how many bytes have been transferred. When unable to calculate percentage, having the partial byte count may help in providing some feedback.
     */
    public $TransferredBytes;

    /**
     * @var float
     * A value representing the current Transfer Speed in Bytes per seconds. Used to track the progress of an individual file transfer.
     */
    public $TransferSpeed;

    /**
     * @var \System\TimeSpan
     * A value representing the calculated 'Estimated time of arrival'. Used to track the progress of an individual file transfer.
     */
    public $ETA;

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
     * @var int
     * Stores the index of the file in the listing. Only used when transferring multiple files or an entire directory.
     */
    public $FileIndex;

    /**
     * @var int
     * Stores the total count of the files to be transferred. Only used when transferring multiple files or an entire directory.
     */
    public $FileCount;

    /**
     * Convert Transfer Speed (bytes per second) in human readable format
     * @return string
     */
    public function TransferSpeedToString() {}

    /**
     * Create a new FtpProgress object for a file transfer and calculate the ETA, Percentage and Transfer Speed.
     * @param int $fileSize
     * @param int $position
     * @param int $bytesProcessed
     * @param \System\TimeSpan $elapsedtime
     * @param string $localPath
     * @param string $remotePath
     * @param \FluentFTP\FtpProgress $metaProgress
     * @return \FluentFTP\FtpProgress
     */
    public static function Generate($fileSize, $position, $bytesProcessed, $elapsedtime, $localPath, $remotePath, $metaProgress) {}

}
