<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.IFtpClient
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface for the FtpClient class. For detailed documentation of the methods, please see the FtpClient class or check the Wiki on the FluentFTP Github project.
 */
interface IFtpClient extends \System\IDisposable
{
    /**
     * @property bool $IsDisposed
     * @property \FluentFTP\FtpIpVersion $InternetProtocolVersions
     * @property int $SocketPollInterval
     * @property bool $StaleDataCheck
     * @property bool $IsConnected
     * @property bool $EnableThreadSafeDataConnections
     * @property int $NoopInterval
     * @property bool $CheckCapabilities
     * @property \System\Text\Encoding $Encoding
     * @property string $Host
     * @property int $Port
     * @property \System\Net\NetworkCredential $Credentials
     * @property int $MaximumDereferenceCount
     * @property \System\Security\Cryptography\X509Certificates\X509CertificateCollection $ClientCertificates
     * @property \FluentFTP\FtpDataConnectionType $DataConnectionType
     * @property bool $DisconnectWithQuit
     * @property bool $DisconnectWithShutdown
     * @property int $ConnectTimeout
     * @property int $ReadTimeout
     * @property int $DataConnectionConnectTimeout
     * @property int $DataConnectionReadTimeout
     * @property bool $SocketKeepAlive
     * @property \FluentFTP\FtpHashAlgorithm $HashAlgorithms
     * @property \FluentFTP\FtpEncryptionMode $EncryptionMode
     * @property bool $DataConnectionEncryption
     * @property \System\Security\Authentication\SslProtocols $SslProtocols
     * @property \FluentFTP\FtpsBuffering $SslBuffering
     * @property bool $ValidateAnyCertificate
     * @property bool $ValidateCertificateRevocation
     * @property string $SystemType
     * @property \FluentFTP\FtpServer $ServerType
     * @property \FluentFTP\Servers\FtpBaseServer $ServerHandler
     * @property \FluentFTP\FtpOperatingSystem $ServerOS
     * @property string $ConnectionType
     * @property \FluentFTP\FtpReply $LastReply
     * @property \FluentFTP\FtpDataType $ListingDataType
     * @property \FluentFTP\FtpParser $ListingParser
     * @property \System\Globalization\CultureInfo $ListingCulture
     * @property bool $RecursiveList
     * @property float $TimeZone
     * @property float $LocalTimeZone
     * @property \FluentFTP\FtpDate $TimeConversion
     * @property bool $BulkListing
     * @property int $BulkListingLength
     * @property int $TransferChunkSize
     * @property int $LocalFileBufferSize
     * @property int $RetryAttempts
     * @property int $UploadRateLimit
     * @property int $DownloadRateLimit
     * @property bool $DownloadZeroByteFiles
     * @property \FluentFTP\FtpDataType $UploadDataType
     * @property \FluentFTP\FtpDataType $DownloadDataType
     * @property bool $UploadDirectoryDeleteExcluded
     * @property bool $DownloadDirectoryDeleteExcluded
     * @property \FluentFTP\FtpDataType $FXPDataType
     * @property int $FXPProgressInterval
     * @property bool $SendHost
     * @property string $SendHostDomain
     * @property \Pchp\Core\ClrEvent $ValidateCertificate
     */
    /**
     * @param string $command
     * @return \FluentFTP\FtpReply
     */
    public function Execute($command);

    /**
     * @return \FluentFTP\FtpReply
     */
    public function GetReply();

    /**
     * @return void
     */
    public function Connect();

    /**
     * @return \FluentFTP\FtpProfile
     */
    public function AutoConnect();

    /**
     * @return void
     */
    public function Disconnect();

    /**
     * @param \FluentFTP\FtpCapability $cap
     * @return bool
     */
    public function HasFeature($cap);

    /**
     * @return void
     */
    public function DisableUTF8();

    /**
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function ConnectAsync($token = null);

    /**
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function DisconnectAsync($token = null);

    /**
     * @param string $path
     * @return void
     */
    public function DeleteFile($path);

    /**
     * @param string $path
     * @return void
     */
    public function DeleteDirectory($path);

    /**
     * @param string $path
     * @return bool
     */
    public function DirectoryExists($path);

    /**
     * @param string $path
     * @return bool
     */
    public function FileExists($path);

    /**
     * @param string $path
     * @return bool
     */
    public function CreateDirectory($path);

    /**
     * @param string $path
     * @param string $dest
     * @return void
     */
    public function Rename($path, $dest);

    /**
     * @param string $path
     * @param string $dest
     * @param \FluentFTP\FtpRemoteExists $existsMode
     * @return bool
     */
    public function MoveFile($path, $dest, $existsMode = null);

    /**
     * @param string $path
     * @param string $dest
     * @param \FluentFTP\FtpRemoteExists $existsMode
     * @return bool
     */
    public function MoveDirectory($path, $dest, $existsMode = null);

    /**
     * @param string $path
     * @param int $permissions
     * @return void
     */
    public function SetFilePermissions($path, $permissions);

    /**
     * @param string $path
     * @param int $permissions
     * @return void
     */
    public function Chmod($path, $permissions);

    /**
     * @param string $path
     * @return \FluentFTP\FtpListItem
     */
    public function GetFilePermissions($path);

    /**
     * @param string $path
     * @return int
     */
    public function GetChmod($path);

    /**
     * @param \FluentFTP\FtpListItem $item
     * @return \FluentFTP\FtpListItem
     */
    public function DereferenceLink($item);

    /**
     * @param string $path
     * @return void
     */
    public function SetWorkingDirectory($path);

    /**
     * @return string
     */
    public function GetWorkingDirectory();

    /**
     * @param string $path
     * @param int $defaultValue
     * @return int
     */
    public function GetFileSize($path, $defaultValue = null);

    /**
     * @param string $path
     * @return \System\DateTime
     */
    public function GetModifiedTime($path);

    /**
     * @param string $path
     * @param \System\DateTime $date
     * @return void
     */
    public function SetModifiedTime($path, $date);

    /**
     * @param string $path
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function DeleteFileAsync($path, $token = null);

    /**
     * @param string $path
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function DeleteDirectoryAsync($path, $token = null);

    /**
     * @param string $path
     * @param string $dest
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function RenameAsync($path, $dest, $token = null);

    /**
     * @param string $path
     * @param int $permissions
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function SetFilePermissionsAsync($path, $permissions, $token = null);

    /**
     * @param string $path
     * @param int $permissions
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function ChmodAsync($path, $permissions, $token = null);

    /**
     * @param string $path
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function SetWorkingDirectoryAsync($path, $token = null);

    /**
     * @param string $path
     * @param \System\DateTime $date
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function SetModifiedTimeAsync($path, $date, $token = null);

    /**
     * @param string $path
     * @param bool $dateModified
     * @return \FluentFTP\FtpListItem
     */
    public function GetObjectInfo($path, $dateModified = null);

    /**
     * @return array
     */
    public function GetListing();

    /**
     * @return array
     */
    public function GetNameListing();

    /**
     * @param string $path
     * @param \FluentFTP\FtpDataType $type
     * @param int $restart
     * @param bool $checkIfFileExists
     * @return \System\IO\Stream
     */
    public function OpenRead($path, $type = null, $restart = null, $checkIfFileExists = null);

    /**
     * @param string $path
     * @param \FluentFTP\FtpDataType $type
     * @param bool $checkIfFileExists
     * @return \System\IO\Stream
     */
    public function OpenWrite($path, $type = null, $checkIfFileExists = null);

    /**
     * @param string $path
     * @param \FluentFTP\FtpDataType $type
     * @param bool $checkIfFileExists
     * @return \System\IO\Stream
     */
    public function OpenAppend($path, $type = null, $checkIfFileExists = null);

    /**
     * @param string $path
     * @param \FluentFTP\FtpHashAlgorithm $algorithm
     * @return \FluentFTP\FtpHash
     */
    public function GetChecksum($path, $algorithm = null);

    /**
     * @param string $localPath
     * @param string $remotePath
     * @param \FluentFTP\FtpCompareOption $options
     * @return \FluentFTP\FtpCompareResult
     */
    public function CompareFile($localPath, $remotePath, $options = null);

    /**
     * @method void Connect(\FluentFTP\FtpProfile $profile)
     * @method \System\Threading\Tasks\Task ConnectAsync(\FluentFTP\FtpProfile $profile, \System\Threading\CancellationToken $token)
     * @method void DeleteDirectory(string $path, \FluentFTP\FtpListOption $options)
     * @method bool CreateDirectory(string $path, bool $force)
     * @method void SetFilePermissions(string $path, \FluentFTP\FtpPermission $owner, \FluentFTP\FtpPermission $group, \FluentFTP\FtpPermission $other)
     * @method void Chmod(string $path, \FluentFTP\FtpPermission $owner, \FluentFTP\FtpPermission $group, \FluentFTP\FtpPermission $other)
     * @method \FluentFTP\FtpListItem DereferenceLink(\FluentFTP\FtpListItem $item, int $recMax)
     * @method \System\Threading\Tasks\Task DeleteDirectoryAsync(string $path, \FluentFTP\FtpListOption $options, \System\Threading\CancellationToken $token)
     * @method \System\Threading\Tasks\Task SetFilePermissionsAsync(string $path, \FluentFTP\FtpPermission $owner, \FluentFTP\FtpPermission $group, \FluentFTP\FtpPermission $other, \System\Threading\CancellationToken $token)
     * @method \System\Threading\Tasks\Task ChmodAsync(string $path, \FluentFTP\FtpPermission $owner, \FluentFTP\FtpPermission $group, \FluentFTP\FtpPermission $other, \System\Threading\CancellationToken $token)
     * @method array GetListing(string $path)
     * @method array GetListing(string $path, \FluentFTP\FtpListOption $options)
     * @method array GetNameListing(string $path)
     * @method \System\IO\Stream OpenRead(string $path, \FluentFTP\FtpDataType $type, int $restart, int $fileLen)
     * @method \System\IO\Stream OpenWrite(string $path, \FluentFTP\FtpDataType $type, int $fileLen)
     * @method \System\IO\Stream OpenAppend(string $path, \FluentFTP\FtpDataType $type, int $fileLen)
     */
}
