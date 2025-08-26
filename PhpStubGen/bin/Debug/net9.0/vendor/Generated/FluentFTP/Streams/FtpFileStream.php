<?php
declare(strict_types=1);

namespace FluentFTP\Streams;

/**
 * Stub generated from .NET type FluentFTP.Streams.FtpFileStream
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class FtpFileStream
{
    /**
     * Returns the file size using synchronous file I/O.
     * @param string $localPath
     * @param bool $checkExists
     * @return int
     */
    public static function GetFileSize($localPath, $checkExists) {}

    /**
     * Returns the file size using synchronous file I/O.
     * @param string $localPath
     * @return \System\DateTime
     */
    public static function GetFileDateModifiedUtc($localPath) {}

    /**
     * Returns a new stream to upload a file from disk. If the file fits within the fileSizeLimit, then it is read in a single disk call and stored in memory, and a MemoryStream is returned. If it is larger than that, then a regular read-only FileStream is returned.
     * @param \FluentFTP\FtpClient $client
     * @param string $localPath
     * @param bool $isAsync
     * @param int $fileSizeLimit
     * @param int $knownLocalFileSize
     * @return \System\IO\Stream
     */
    public static function GetFileReadStream($client, $localPath, $isAsync, $fileSizeLimit, $knownLocalFileSize = null) {}

    /**
     * Returns a new stream to download a file to disk. If the file fits within the fileSizeLimit, then a new MemoryStream is returned. If it is larger than that, then a regular writable FileStream is returned.
     * @param \FluentFTP\FtpClient $client
     * @param string $localPath
     * @param bool $isAsync
     * @param int $fileSizeLimit
     * @param int $knownRemoteFileSize
     * @param bool $isAppend
     * @param int $restartPos
     * @return \System\IO\Stream
     */
    public static function GetFileWriteStream($client, $localPath, $isAsync, $fileSizeLimit, $knownRemoteFileSize = null, $isAppend = null, $restartPos = null) {}

    /**
     * If the stream is a MemoryStream, completes the quick download by writing the file to disk.
     * @param \System\IO\Stream $fileStream
     * @param string $localPath
     * @return void
     */
    public static function CompleteQuickFileWrite($fileStream, $localPath) {}

    /**
     * If the stream is a MemoryStream, completes the quick download by writing the file to disk.
     * @param \System\IO\Stream $fileStream
     * @param string $localPath
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public static function CompleteQuickFileWriteAsync($fileStream, $localPath, $token) {}

}
