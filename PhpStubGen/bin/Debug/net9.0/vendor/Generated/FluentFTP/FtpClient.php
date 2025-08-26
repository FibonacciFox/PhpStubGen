<?php
declare(strict_types=1);

namespace FluentFTP;

/**
 * Stub generated from .NET type FluentFTP.FtpClient
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A connection to a single FTP server. Interacts with any FTP/FTPS server and provides a high-level and low-level API to work with files and folders.  Debugging problems with FTP is much easier when you enable logging. See the FAQ on our Github project page for more info.
 */
class FtpClient implements \FluentFTP\IFtpClient
{
    /**
     * @var \FluentFTP\FtpClientState
     * Returns the current FTP client status flags. For advanced use only.
     */
    public $Status;

    /**
     * @var bool
     * Gets a value indicating if this object has already been disposed.
     */
    public $IsDisposed;

    /**
     * @var \FluentFTP\FtpIpVersion
     * Flags specifying which versions of the internet protocol (IPV4 or IPV6) to support when making a connection. All addresses returned during name resolution are tried until a successful connection is made. You can fine tune which versions of the internet protocol to use by adding or removing flags here. I.e., setting this property to FtpIpVersion.IPv4 will cause the connection process to ignore IPv6 addresses. The default value is ANY version.
     */
    public $InternetProtocolVersions;

    /**
     * @var int
     * Gets or sets the length of time in milliseconds that must pass since the last socket activity before calling on the socket to test for connectivity. Setting this interval too low will have a negative impact on performance. Setting this interval to 0 disables Polling all together. The default value is 15 seconds.
     */
    public $SocketPollInterval;

    /**
     * @var bool
     * Gets or sets a value indicating whether a test should be performed to see if there is stale (unrequested data) sitting on the socket. In some cases the control connection may time out but before the server closes the connection it might send a 4xx response that was unexpected and can cause synchronization errors with transactions. To avoid this problem the  method checks to see if there is any data available on the socket before executing a command. On Azure hosting platforms this check can cause an exception to be thrown. In order to work around the exception you can set this property to false which will skip the test entirely however doing so eliminates the best effort attempt of detecting such scenarios. See this thread for more details about the Azure problem: https://netftp.codeplex.com/discussions/535879
     */
    public $StaleDataCheck;

    /**
     * @var bool
     * Returns true if the connection to the FTP server is open. WARNING: Returns true even if our credentials are incorrect but connection to the server is open. See the IsAuthenticated property if you want to check if we are correctly logged in.
     */
    public $IsConnected;

    /**
     * @var bool
     * Returns true if the connection to the FTP server is open and if the FTP server accepted our credentials.
     */
    public $IsAuthenticated;

    /**
     * @var bool
     * When this value is set to true (default) the control connection is cloned and a new connection the server is established for the data channel operation. This is a thread safe approach to make asynchronous operations on a single control connection transparent to the developer.
     */
    public $EnableThreadSafeDataConnections;

    /**
     * @var int
     * Gets or sets the length of time in milliseconds after last command (NOOP or other) that a NOOP command is sent by . This is called during downloading/uploading if is false. Setting this interval to 0 disables  all together. The default value is 0 (disabled).
     */
    public $NoopInterval;

    /**
     * @var bool
     * When this value is set to true (default) the control connection will set which features are available by executing the FEAT command when the connect method is called.
     */
    public $CheckCapabilities;

    /**
     * @var \System\Text\Encoding
     * Gets or sets the text encoding being used when talking with the server. The default value is  however upon connection, the client checks for UTF8 support and if it's there this property is switched over to . Manually setting this value overrides automatic detection based on the FEAT list; if you change this value it's always used regardless of what the server advertises, if anything.
     */
    public $Encoding;

    /**
     * @var string
     * The server to connect to
     */
    public $Host;

    /**
     * @var int
     * The port to connect to. If this value is set to 0 (Default) the port used will be determined by the type of SSL used or if no SSL is to be used it will automatically connect to port 21.
     */
    public $Port;

    /**
     * @var \System\Net\NetworkCredential
     * Credentials used for authentication
     */
    public $Credentials;

    /**
     * @var int
     * Gets or sets a value that controls the maximum depth of recursion that  will follow symbolic links before giving up. You can also specify the value to be used as one of the overloaded parameters to the method. The default value is 20. Specifying -1 here means indefinitely try to resolve a link. This is not recommended for obvious reasons (stack overflow).
     */
    public $MaximumDereferenceCount;

    /**
     * @var \System\Security\Cryptography\X509Certificates\X509CertificateCollection
     * Client certificates to be used in SSL authentication process
     */
    public $ClientCertificates;

    /**
     * @var int
     * Maximum number of passive connections made in order to find a working port for Passive Data Connection (PASV and EPSV). Only used if PassiveBlockedPorts is non-null.
     */
    public $PassiveMaxAttempts;

    /**
     * @var \FluentFTP\FtpDataConnectionType
     * Data connection type, default is AutoPassive which tries a connection with EPSV first and if it fails then tries PASV before giving up. If you know exactly which kind of connection you need you can slightly increase performance by defining a specific type of passive or active data connection here.
     */
    public $DataConnectionType;

    /**
     * @var bool
     * Disconnect from the server without sending QUIT. This helps work around IOExceptions caused by buggy connection resets when closing the control connection.
     */
    public $DisconnectWithQuit;

    /**
     * @var bool
     * Before we disconnect from the server, send the Shutdown signal on the socket stream.
     */
    public $DisconnectWithShutdown;

    /**
     * @var int
     * Gets or sets the length of time in milliseconds to wait for a connection attempt to succeed before giving up. Default is 15000 (15 seconds).
     */
    public $ConnectTimeout;

    /**
     * @var int
     * Gets or sets the length of time wait in milliseconds for data to be read from the underlying stream. The default value is 15000 (15 seconds).
     */
    public $ReadTimeout;

    /**
     * @var int
     * Gets or sets the length of time in milliseconds for a data connection to be established before giving up. Default is 15000 (15 seconds).
     */
    public $DataConnectionConnectTimeout;

    /**
     * @var int
     * Gets or sets the length of time in milliseconds the data channel should wait for the server to send data. Default value is 15000 (15 seconds).
     */
    public $DataConnectionReadTimeout;

    /**
     * @var bool
     * Gets or sets a value indicating if  should be set on the underlying stream's socket. If the connection is alive, the option is adjusted in real-time. The value is stored and the KeepAlive option is set accordingly upon any new connections. The value set here is also applied to all future data streams. It has no affect on cloned control connections or data connections already in progress. The default value is false.
     */
    public $SocketKeepAlive;

    /**
     * @var \FluentFTP\FtpHashAlgorithm
     * Get the hash types supported by the server for use with the HASH Command. This is a recent extension to the protocol that is not fully standardized and is not guaranteed to work. See here for more details: http://tools.ietf.org/html/draft-bryan-ftpext-hash-02
     */
    public $HashAlgorithms;

    /**
     * @var \FluentFTP\FtpEncryptionMode
     * Type of SSL to use, or none. Default is none. Explicit is TLS, Implicit is SSL.
     */
    public $EncryptionMode;

    /**
     * @var bool
     * Indicates if data channel transfers should be encrypted. Only valid if property is not equal to .
     */
    public $DataConnectionEncryption;

    /**
     * @var \System\Security\Authentication\SslProtocols
     * Encryption protocols to use. Only valid if EncryptionMode property is not equal to . Default value is .NET Framework defaults from the  class.
     */
    public $SslProtocols;

    /**
     * @var \FluentFTP\FtpsBuffering
     * Whether to use SSL Buffering to speed up data transfer during FTP operations. SSL Buffering is always disabled on .NET 5.0 and later due to platform issues (see issue 682 in FluentFTP issue tracker).
     */
    public $SslBuffering;

    /**
     * @var \System\Security\Authentication\SslProtocols
     * The negotiated SSL/TLS protocol version. Will return a valid value after connection is complete. Before connection it will return `SslProtocols.None`.
     */
    public $SslProtocolActive;

    /**
     * @var bool
     * Checks if FTPS/SSL encryption is currently active. Useful to see if your server supports FTPS, when using FtpEncryptionMode.Auto.
     */
    public $IsEncrypted;

    /**
     * @var bool
     * Accept any SSL certificate received from the server and skip performing the validation using the ValidateCertificate callback. Useful for Powershell users.
     */
    public $ValidateAnyCertificate;

    /**
     * @var bool
     * Indicates if the certificate revocation list is checked during authentication. Useful when you need to maintain the certificate chain validation, but skip the certificate revocation check. WARNING: Enabling this can cause memory leaks in some conditions (see issue #710 for details).
     */
    public $ValidateCertificateRevocation;

    /**
     * @var string
     * Gets the type of system/server that we're connected to. Typically begins with "WINDOWS" or "UNIX".
     */
    public $SystemType;

    /**
     * @var \FluentFTP\FtpServer
     * Gets the type of the FTP server software that we're connected to.
     */
    public $ServerType;

    /**
     * @var \FluentFTP\Servers\FtpBaseServer
     * Gets the type of the FTP server handler. This is automatically set based on the detected FTP server, if it is detected. You can manually set this property to implement handling for a custom FTP server.
     */
    public $ServerHandler;

    /**
     * @var \FluentFTP\FtpOperatingSystem
     * Gets the operating system of the FTP server that we're connected to.
     */
    public $ServerOS;

    /**
     * @var string
     * Gets the connection type
     */
    public $ConnectionType;

    /**
     * @var \FluentFTP\FtpReply
     * Gets the last reply received from the server
     */
    public $LastReply;

    /**
     * @var \FluentFTP\FtpDataType
     * Controls if the file listings are downloaded in Binary or ASCII mode.
     */
    public $ListingDataType;

    /**
     * @var \FluentFTP\FtpParser
     * File listing parser to be used. Automatically calculated based on the type of the server at the time of connection. If you want to override this property, make sure to do it after calling Connect.
     */
    public $ListingParser;

    /**
     * @var \System\Globalization\CultureInfo
     * Culture used to parse file listings
     */
    public $ListingCulture;

    /**
     * @var \FluentFTP\FtpClient\CustomParser
     * Custom file listing parser to be used.
     */
    public $ListingCustomParser;

    /**
     * @var bool
     * Detect if your FTP server supports the recursive LIST command (LIST -R). If you know for sure that this is supported, return true here.
     */
    public $RecursiveList;

    /**
     * @var float
     * The timezone of the FTP server. If the server is in Tokyo with UTC+9 then set this to 9. If the server returns timestamps in UTC then keep this 0.
     */
    public $TimeZone;

    /**
     * @var float
     * The timezone of your machine. If your machine is in Tokyo with UTC+9 then set this to 9. If your machine is synchronized with UTC then keep this 0.
     */
    public $LocalTimeZone;

    /**
     * @var \FluentFTP\FtpDate
     * Server timestamps are converted into the given timezone. ServerTime will return the original timestamp. LocalTime will convert the timestamp into your local machine's timezone. UTC will convert the timestamp into UTC format (GMT+0). You need to set TimeZone and LocalTimeZone (.NET core only) for these to work.
     */
    public $TimeConversion;

    /**
     * @var bool
     * If true, increases performance of GetListing by reading multiple lines of the file listing at once. If false then GetListing will read file listings line-by-line. If GetListing is having issues with your server, set it to false.  The number of bytes read is based upon .
     */
    public $BulkListing;

    /**
     * @var int
     * Bytes to read during GetListing. Only honored if  is true.
     */
    public $BulkListingLength;

    /**
     * @var int
     * Gets or sets the number of bytes transferred in a single chunk (a single FTP command). Used by / and / to transfer large files in multiple chunks.
     */
    public $TransferChunkSize;

    /**
     * @var int
     * Gets or sets the size of the file buffer when reading and writing files on the local file system. Used by / and / and all the other file and directory transfer methods.
     */
    public $LocalFileBufferSize;

    /**
     * @var int
     * Gets or sets the retry attempts allowed when a verification failure occurs during download or upload. This value must be set to 1 or more.
     */
    public $RetryAttempts;

    /**
     * @var int
     * Rate limit for uploads in kbyte/s. Set this to 0 for unlimited speed. Honored by high-level API such as Upload(), Download(), UploadFile(), DownloadFile()..
     */
    public $UploadRateLimit;

    /**
     * @var int
     * Rate limit for downloads in kbytes/s. Set this to 0 for unlimited speed. Honored by high-level API such as Upload(), Download(), UploadFile(), DownloadFile()..
     */
    public $DownloadRateLimit;

    /**
     * @var bool
     * Controls if zero-byte files should be downloaded or skipped. If false, then no file is created/overwritten into the filesystem.
     */
    public $DownloadZeroByteFiles;

    /**
     * @var \FluentFTP\FtpDataType
     * Controls if the high-level API uploads files in Binary or ASCII mode.
     */
    public $UploadDataType;

    /**
     * @var \FluentFTP\FtpDataType
     * Controls if the high-level API downloads files in Binary or ASCII mode.
     */
    public $DownloadDataType;

    /**
     * @var bool
     * Controls if the UploadDirectory API deletes the excluded files when uploading in Mirror mode. If true, then any files that are excluded will be deleted from the FTP server if they are excluded from the local system. This is done to keep the server in sync with the local system. But if it is false, the excluded files are not touched on the server, and simply ignored.
     */
    public $UploadDirectoryDeleteExcluded;

    /**
     * @var bool
     * Controls if the DownloadDirectory API deletes the excluded files when downloading in Mirror mode. If true, then any files that are excluded will be deleted from the local filesystem if they are excluded from the FTP server. This is done to keep the local filesystem in sync with the FTP server. But if it is false, the excluded files are not touched on the local filesystem, and simply ignored.
     */
    public $DownloadDirectoryDeleteExcluded;

    /**
     * @var \FluentFTP\FtpDataType
     * Controls if the FXP server-to-server file transfer API uses Binary or ASCII mode.
     */
    public $FXPDataType;

    /**
     * @var int
     * Controls how often the progress reports are sent during an FXP file transfer. The default value is 1000 (1 second).
     */
    public $FXPProgressInterval;

    /**
     * @var bool
     * Controls if the HOST command is sent immediately after the handshake. Useful when you are using shared hosting and you need to inform the FTP server which domain you want to connect to.
     */
    public $SendHost;

    /**
     * @var string
     * Controls which domain is sent with the HOST command. If this is null, then the Host parameter of the FTP client is sent.
     */
    public $SendHostDomain;

    /**
     * @var \System\Net\IPAddress
     * The local socket will be bound to the given local IP/interface. This is useful if you have several usable public IP addresses and want to use a particular one.
     */
    public $SocketLocalIp;

    /**
     * @var \System\Net\IPEndPoint
     * Returns the local end point of the FTP socket, if it is available.
     */
    public $SocketLocalEndPoint;

    /**
     * @var \System\Net\IPEndPoint
     * Returns the remote end point of the FTP socket, if it is available.
     */
    public $SocketRemoteEndPoint;

    /**
     * @var \FluentFTP\FtpZOSListRealm
     * During and after a z/OS GetListing(), this value shows the z/OS filesystem realm that was encountered.
     */
    public $zOSListingRealm;

    /**
     * @var int
     * During and after a z/OS GetListing(), this value shows the the LRECL that was encountered (for a realm = Member only). The value is used internally to calculate member sizes
     */
    public $zOSListingLRECL;

    /**
     * @var \Pchp\Core\ClrEvent
     * Event is fired to validate SSL certificates. If this event is not handled and there are errors validating the certificate the connection will be aborted. Not fired if ValidateAnyCertificate is set to true.
     * Use: $hook = $this->ValidateCertificate->add(callable $callback);
     */
    public $ValidateCertificate;

    /**
     * @method void Connect(\FluentFTP\FtpProfile $profile)
     * @method \FluentFTP\FtpClient Connect(\System\Uri $uri, bool $checkcertificate)
     * @method \FluentFTP\FtpClient Connect(\System\Uri $uri)
     * @method \System\Threading\Tasks\Task ConnectAsync(\FluentFTP\FtpProfile $profile, \System\Threading\CancellationToken $token)
     * @method void SetFilePermissions(string $path, \FluentFTP\FtpPermission $owner, \FluentFTP\FtpPermission $group, \FluentFTP\FtpPermission $other)
     * @method \System\Threading\Tasks\Task SetFilePermissionsAsync(string $path, \FluentFTP\FtpPermission $owner, \FluentFTP\FtpPermission $group, \FluentFTP\FtpPermission $other, \System\Threading\CancellationToken $token)
     * @method void Chmod(string $path, \FluentFTP\FtpPermission $owner, \FluentFTP\FtpPermission $group, \FluentFTP\FtpPermission $other)
     * @method \System\Threading\Tasks\Task ChmodAsync(string $path, \FluentFTP\FtpPermission $owner, \FluentFTP\FtpPermission $group, \FluentFTP\FtpPermission $other, \System\Threading\CancellationToken $token)
     * @method \FluentFTP\FtpListItem DereferenceLink(\FluentFTP\FtpListItem $item, int $recMax)
     * @method void DeleteDirectory(string $path, \FluentFTP\FtpListOption $options)
     * @method \System\Threading\Tasks\Task DeleteDirectoryAsync(string $path, \FluentFTP\FtpListOption $options, \System\Threading\CancellationToken $token)
     * @method bool CreateDirectory(string $path, bool $force)
     * @method array GetListing(string $path)
     * @method array GetListing(string $path, \FluentFTP\FtpListOption $options)
     * @method array GetNameListing(string $path)
     * @method \System\IO\Stream OpenRead(string $path, \FluentFTP\FtpDataType $type, int $restart, int $fileLen)
     * @method \System\IO\Stream OpenWrite(string $path, \FluentFTP\FtpDataType $type, int $fileLen)
     * @method \System\IO\Stream OpenAppend(string $path, \FluentFTP\FtpDataType $type, int $fileLen)
     */
    /**
     * Connect to the server
     * @return void
     */
    public function Connect() {}

    /**
     * Connect to the server
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function ConnectAsync($token = null) {}

    /**
     * Load the given connection profile and configure the FTP client instance accordingly.
     * @param \FluentFTP\FtpProfile $profile Connection profile. Not modified.
     * @return void
     */
    public function LoadProfile($profile) {}

    /**
     * Automatic FTP and FTPS connection negotiation. This method tries every possible combination of the FTP connection properties, and connects to the first successful profile. Returns the FtpProfile if the connection succeeded, or null if it failed. It will throw exceptions for permanent failures like invalid host or invalid credentials.
     * @return \FluentFTP\FtpProfile
     */
    public function AutoConnect() {}

    /**
     * Disconnects from the server, releases resources held by this object.
     * @return void
     */
    public function Dispose() {}

    /**
     * Clones the FTP client control connection. Used for opening multiple data streams. You will need to manually connect after cloning.
     * @return \FluentFTP\FtpClient A new FTP client connection with the same property settings as this one.
     */
    public function Clone() {}

    /**
     * Disconnects from the server
     * @return void
     */
    public function Disconnect() {}

    /**
     * Disconnects from the server asynchronously
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function DisconnectAsync($token = null) {}

    /**
     * Compare the specified local file with the remote file on the FTP server using various kinds of quick equality checks. In Auto mode, the file size and checksum are compared. Comparing the checksum of a file is a quick way to check if the contents of the files are exactly equal without downloading a copy of the file. You can use the option flags to compare any combination of: file size, checksum, date modified.
     * @param string $localPath The full or relative path to the file on the local file system
     * @param string $remotePath The full or relative path to the file on the server
     * @param \FluentFTP\FtpCompareOption $options Types of equality checks to perform. Use Auto to compare file size and checksum.
     * @return \FluentFTP\FtpCompareResult
     */
    public function CompareFile($localPath, $remotePath, $options = null) {}

    /**
     * Deletes a file on the server
     * @param string $path The full or relative path to the file
     * @return void
     */
    public function DeleteFile($path) {}

    /**
     * Deletes a file from the server asynchronously
     * @param string $path The full or relative path to the file
     * @param \System\Threading\CancellationToken $token The token that can be used to cancel the entire process
     * @return \System\Threading\Tasks\Task
     */
    public function DeleteFileAsync($path, $token = null) {}

    /**
     * Checks if a file exists on the server.
     * @param string $path The full or relative path to the file
     * @return bool True if the file exists
     */
    public function FileExists($path) {}

    /**
     * Renames an object on the remote file system. Low level method that should NOT be used in most cases. Prefer MoveFile() and MoveDirectory(). Throws exceptions if the file does not exist, or if the destination file already exists.
     * @param string $path The full or relative path to the object
     * @param string $dest The new full or relative path including the new name of the object
     * @return void
     */
    public function Rename($path, $dest) {}

    /**
     * Renames an object on the remote file system asynchronously. Low level method that should NOT be used in most cases. Prefer MoveFile() and MoveDirectory(). Throws exceptions if the file does not exist, or if the destination file already exists.
     * @param string $path The full or relative path to the object
     * @param string $dest The new full or relative path including the new name of the object
     * @param \System\Threading\CancellationToken $token The token that can be used to cancel the entire process
     * @return \System\Threading\Tasks\Task
     */
    public function RenameAsync($path, $dest, $token = null) {}

    /**
     * Moves a file on the remote file system from one directory to another. Always checks if the source file exists. Checks if the dest file exists based on the `existsMode` parameter. Only throws exceptions for critical errors.
     * @param string $path The full or relative path to the object
     * @param string $dest The new full or relative path including the new name of the object
     * @param \FluentFTP\FtpRemoteExists $existsMode Should we check if the dest file exists? And if it does should we overwrite/skip the operation?
     * @return bool Whether the file was moved
     */
    public function MoveFile($path, $dest, $existsMode = null) {}

    /**
     * Modify the permissions of the given file/folder. Only works on *NIX systems, and not on Windows/IIS servers. Only works if the FTP server supports the SITE CHMOD command (requires the CHMOD extension to be installed and enabled). Throws FtpCommandException if there is an issue.
     * @param string $path The full or relative path to the item
     * @param int $permissions The permissions in CHMOD format
     * @return void
     */
    public function SetFilePermissions($path, $permissions) {}

    /**
     * Modify the permissions of the given file/folder. Only works on *NIX systems, and not on Windows/IIS servers. Only works if the FTP server supports the SITE CHMOD command (requires the CHMOD extension to be installed and enabled). Throws FtpCommandException if there is an issue.
     * @param string $path The full or relative path to the item
     * @param int $permissions The permissions in CHMOD format
     * @param \System\Threading\CancellationToken $token The token that can be used to cancel the entire process
     * @return \System\Threading\Tasks\Task
     */
    public function SetFilePermissionsAsync($path, $permissions, $token = null) {}

    /**
     * Modify the permissions of the given file/folder. Only works on *NIX systems, and not on Windows/IIS servers. Only works if the FTP server supports the SITE CHMOD command (requires the CHMOD extension to be installed and enabled). Throws FtpCommandException if there is an issue.
     * @param string $path The full or relative path to the item
     * @param int $permissions The permissions in CHMOD format
     * @return void
     */
    public function Chmod($path, $permissions) {}

    /**
     * Modify the permissions of the given file/folder. Only works on *NIX systems, and not on Windows/IIS servers. Only works if the FTP server supports the SITE CHMOD command (requires the CHMOD extension to be installed and enabled). Throws FtpCommandException if there is an issue.
     * @param string $path The full or relative path to the item
     * @param int $permissions The permissions in CHMOD format
     * @param \System\Threading\CancellationToken $token The token that can be used to cancel the entire process
     * @return \System\Threading\Tasks\Task
     */
    public function ChmodAsync($path, $permissions, $token = null) {}

    /**
     * Retrieve the permissions of the given file/folder as an FtpListItem object with all "Permission" properties set. Throws FtpCommandException if there is an issue. Returns null if the server did not specify a permission value. Use `GetChmod` if you required the integer value instead.
     * @param string $path The full or relative path to the item
     * @return \FluentFTP\FtpListItem
     */
    public function GetFilePermissions($path) {}

    /**
     * Retrieve the permissions of the given file/folder as an integer in the CHMOD format. Throws FtpCommandException if there is an issue. Returns 0 if the server did not specify a permission value. Use `GetFilePermissions` if you required the permissions in the FtpPermission format.
     * @param string $path The full or relative path to the item
     * @return int
     */
    public function GetChmod($path) {}

    /**
     * Recursively dereferences a symbolic link. See the MaximumDereferenceCount property for controlling how deep this method will recurse before giving up.
     * @param \FluentFTP\FtpListItem $item The symbolic link
     * @return \FluentFTP\FtpListItem FtpListItem, null if the link can't be dereferenced
     */
    public function DereferenceLink($item) {}

    /**
     * Gets the size of a remote file, in bytes.
     * @param string $path The full or relative path of the file
     * @param int $defaultValue Value to return if there was an error obtaining the file size, or if the file does not exist
     * @return int The size of the file, or defaultValue if there was a problem.
     */
    public function GetFileSize($path, $defaultValue = null) {}

    /**
     * Gets the modified time of a remote file.
     * @param string $path The full path to the file
     * @return \System\DateTime The modified time, or  if there was a problem
     */
    public function GetModifiedTime($path) {}

    /**
     * Changes the modified time of a remote file
     * @param string $path The full path to the file
     * @param \System\DateTime $date The new modified date/time value
     * @return void
     */
    public function SetModifiedTime($path, $date) {}

    /**
     * Gets the modified time of a remote file asynchronously
     * @param string $path The full path to the file
     * @param \System\DateTime $date The new modified date/time value
     * @param \System\Threading\CancellationToken $token The token that can be used to cancel the entire process
     * @return \System\Threading\Tasks\Task
     */
    public function SetModifiedTimeAsync($path, $date, $token = null) {}

    /**
     * Deletes the specified directory and all its contents.
     * @param string $path The full or relative path of the directory to delete
     * @return void
     */
    public function DeleteDirectory($path) {}

    /**
     * Asynchronously removes a directory and all its contents.
     * @param string $path The full or relative path of the directory to delete
     * @param \System\Threading\CancellationToken $token The token that can be used to cancel the entire process
     * @return \System\Threading\Tasks\Task
     */
    public function DeleteDirectoryAsync($path, $token = null) {}

    /**
     * Tests if the specified directory exists on the server. This method works by trying to change the working directory to the path specified. If it succeeds, the directory is changed back to the old working directory and true is returned. False is returned otherwise and since the CWD failed it is assumed the working directory is still the same.
     * @param string $path The path of the directory
     * @return bool True if it exists, false otherwise.
     */
    public function DirectoryExists($path) {}

    /**
     * Creates a directory on the server. If the preceding directories do not exist, then they are created.
     * @param string $path The full or relative path to the new remote directory
     * @return bool
     */
    public function CreateDirectory($path) {}

    /**
     * Moves a directory on the remote file system from one directory to another. Always checks if the source directory exists. Checks if the dest directory exists based on the `existsMode` parameter. Only throws exceptions for critical errors.
     * @param string $path The full or relative path to the object
     * @param string $dest The new full or relative path including the new name of the object
     * @param \FluentFTP\FtpRemoteExists $existsMode Should we check if the dest directory exists? And if it does should we overwrite/skip the operation?
     * @return bool Whether the directory was moved
     */
    public function MoveDirectory($path, $dest, $existsMode = null) {}

    /**
     * Sets the work directory on the server
     * @param string $path The path of the directory to change to
     * @return void
     */
    public function SetWorkingDirectory($path) {}

    /**
     * Sets the working directory on the server asynchronously
     * @param string $path The directory to change to
     * @param \System\Threading\CancellationToken $token The token that can be used to cancel the entire process
     * @return \System\Threading\Tasks\Task
     */
    public function SetWorkingDirectoryAsync($path, $token = null) {}

    /**
     * Gets the current working directory
     * @return string The current working directory, ./ if the response couldn't be parsed.
     */
    public function GetWorkingDirectory() {}

    /**
     * Is the current working directory the root?
     * @return bool true if root.
     */
    public function IsRoot() {}

    /**
     * Disposes and disconnects this FTP client if it was auto-created for an internal operation.
     * @return void
     */
    public function AutoDispose() {}

    /**
     * Retrieves a checksum of the given file using the specified checksum algorithm, or using the first available algorithm that the server supports.
     * @param string $path Full or relative path of the file to checksum
     * @param \FluentFTP\FtpHashAlgorithm $algorithm Specify an algorithm that you prefer, or NONE to use the first available algorithm. If the preferred algorithm is not supported, a blank hash is returned.
     * @return \FluentFTP\FtpHash object containing the value and algorithm. Use the  property to determine if this command was successful. s can be thrown from the underlying calls.
     */
    public function GetChecksum($path, $algorithm = null) {}

    /**
     * @return \FluentFTP\FtpHashAlgorithm
     */
    public function GetHashAlgorithm() {}

    /**
     * @param \FluentFTP\FtpHashAlgorithm $algorithm
     * @return void
     */
    public function SetHashAlgorithm($algorithm) {}

    /**
     * @param string $path
     * @return \FluentFTP\FtpHash
     */
    public function GetHash($path) {}

    /**
     * @param string $path
     * @return string
     */
    public function GetMD5($path) {}

    /**
     * @param string $path
     * @return string
     */
    public function GetXCRC($path) {}

    /**
     * @param string $path
     * @return string
     */
    public function GetXMD5($path) {}

    /**
     * @param string $path
     * @return string
     */
    public function GetXSHA1($path) {}

    /**
     * @param string $path
     * @return string
     */
    public function GetXSHA256($path) {}

    /**
     * @param string $path
     * @return string
     */
    public function GetXSHA512($path) {}

    /**
     * @param \FluentFTP\FtpHashAlgorithm $algorithm
     * @param \System\Threading\CancellationToken $token
     * @return \System\Threading\Tasks\Task
     */
    public function SetHashAlgorithmAsync($algorithm, $token = null) {}

    /**
     * If an FTP Server has "different realms", in which realm is the current working directory.
     * @return \FluentFTP\FtpZOSListRealm The realm
     */
    public function GetZOSListRealm() {}

    /**
     * Returns information about a file system object. Returns null if the server response can't be parsed or the server returns a failure completion code. The error for a failure is logged with FtpTrace. No exception is thrown on error because that would negate the usefulness of this method for checking for the existence of an object.
     * @param string $path The path of the file or folder
     * @param bool $dateModified Get the accurate modified date using another MDTM command
     * @return \FluentFTP\FtpListItem A FtpListItem object
     */
    public function GetObjectInfo($path, $dateModified = null) {}

    /**
     * Gets a file listing from the server from the current working directory. Each  object returned contains information about the file that was able to be retrieved.
     * @return array An array of FtpListItem objects
     */
    public function GetListing() {}

    /**
     * Returns a file/directory listing using the NLST command.
     * @return array A string array of file and directory names if any were returned.
     */
    public function GetNameListing() {}

    /**
     * Log a function call with relevant arguments
     * @param string $function The name of the API function
     * @param array $args The args passed to the function
     * @return void
     */
    public function LogFunc($function, $args = null) {}

    /**
     * Log a message
     * @param \FluentFTP\FtpTraceLevel $eventType The type of tracing event
     * @param string $message The message to write
     * @return void
     */
    public function LogLine($eventType, $message) {}

    /**
     * Log a message, adding an automatic prefix to the message based on the `eventType`
     * @param \FluentFTP\FtpTraceLevel $eventType The type of tracing event
     * @param string $message The message to write
     * @return void
     */
    public function LogStatus($eventType, $message) {}

    /**
     * Calculate you public internet IP using the ipify service. Returns null if cannot be calculated.
     * @return string Public IP Address
     */
    public static function GetPublicIP() {}

    /**
     * Executes a command
     * @param string $command The command to execute
     * @return \FluentFTP\FtpReply The servers reply to the command
     */
    public function Execute($command) {}

    /**
     * Sends the NOOP command according to  (effectively a no-op if 0). Please call  as needed to read the "OK" command sent by the server and prevent stale data on the socket. Note that response is not guaranteed by all FTP servers when sent during file transfers.
     * @return bool true if NOOP command was sent
     */
    public function Noop() {}

    /**
     * Retrieves a reply from the server. Do not execute this method unless you are sure that a reply has been sent, i.e., you executed a command. Doing so will cause the code to hang indefinitely waiting for a server reply that is never coming.
     * @return \FluentFTP\FtpReply FtpReply representing the response from the server
     */
    public function GetReply() {}

    /**
     * Opens the specified file for reading
     * @param string $path The full or relative path of the file
     * @param \FluentFTP\FtpDataType $type ASCII/Binary
     * @param int $restart Resume location
     * @param bool $checkIfFileExists Only set this to false if you are SURE that the file does not exist. If true, it reads the file size and saves it into the stream length.
     * @return \System\IO\Stream A stream for reading the file on the server
     */
    public function OpenRead($path, $type = null, $restart = null, $checkIfFileExists = null) {}

    /**
     * Opens the specified file for writing. Please call GetReply() after you have successfully transferred the file to read the "OK" command sent by the server and prevent stale data on the socket.
     * @param string $path Full or relative path of the file
     * @param \FluentFTP\FtpDataType $type ASCII/Binary
     * @param bool $checkIfFileExists Only set this to false if you are SURE that the file does not exist. If true, it reads the file size and saves it into the stream length.
     * @return \System\IO\Stream A stream for writing to the file on the server
     */
    public function OpenWrite($path, $type = null, $checkIfFileExists = null) {}

    /**
     * Opens the specified file for appending. Please call GetReply() after you have successfully transferred the file to read the "OK" command sent by the server and prevent stale data on the socket.
     * @param string $path The full or relative path to the file to be opened
     * @param \FluentFTP\FtpDataType $type ASCII/Binary
     * @param bool $checkIfFileExists Only set this to false if you are SURE that the file does not exist. If true, it reads the file size and saves it into the stream length.
     * @return \System\IO\Stream A stream for writing to the file on the server
     */
    public function OpenAppend($path, $type = null, $checkIfFileExists = null) {}

    /**
     * If reverse is false, converts the date provided by the FTP server into the timezone required locally. If reverse is true, converts the local timezone date into the date required by the FTP server.  Affected by properties: TimeConversion, TimeZone, LocalTimeZone.
     * @param \System\DateTime $date
     * @param bool $reverse
     * @return \System\DateTime
     */
    public function ConvertDate($date, $reverse = null) {}

    /**
     * Performs a bitwise and to check if the specified flag is set on the   property.
     * @param \FluentFTP\FtpCapability $cap The  to check for
     * @return bool True if the feature was found, false otherwise
     */
    public function HasFeature($cap) {}

    /**
     * Disables UTF8 support and changes the Encoding property back to ASCII. If the server returns an error when trying to turn UTF8 off a FtpCommandException will be thrown.
     * @return void
     */
    public function DisableUTF8() {}

    /**
     * Checks if this FTP/FTPS connection is made through a proxy.
     * @return bool
     */
    public function IsProxy() {}

    /**
     * @return bool
     */
    public function get_IsDisposed() {}

    /**
     * @return \FluentFTP\FtpIpVersion
     */
    public function get_InternetProtocolVersions() {}

    /**
     * @param \FluentFTP\FtpIpVersion $value
     * @return void
     */
    public function set_InternetProtocolVersions($value) {}

    /**
     * @return int
     */
    public function get_SocketPollInterval() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_SocketPollInterval($value) {}

    /**
     * @return bool
     */
    public function get_StaleDataCheck() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_StaleDataCheck($value) {}

    /**
     * @return bool
     */
    public function get_IsConnected() {}

    /**
     * @return bool
     */
    public function get_EnableThreadSafeDataConnections() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_EnableThreadSafeDataConnections($value) {}

    /**
     * @return int
     */
    public function get_NoopInterval() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_NoopInterval($value) {}

    /**
     * @return bool
     */
    public function get_CheckCapabilities() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_CheckCapabilities($value) {}

    /**
     * @return \System\Text\Encoding
     */
    public function get_Encoding() {}

    /**
     * @param \System\Text\Encoding $value
     * @return void
     */
    public function set_Encoding($value) {}

    /**
     * @return string
     */
    public function get_Host() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_Host($value) {}

    /**
     * @return int
     */
    public function get_Port() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_Port($value) {}

    /**
     * @return \System\Net\NetworkCredential
     */
    public function get_Credentials() {}

    /**
     * @param \System\Net\NetworkCredential $value
     * @return void
     */
    public function set_Credentials($value) {}

    /**
     * @return int
     */
    public function get_MaximumDereferenceCount() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_MaximumDereferenceCount($value) {}

    /**
     * @return \System\Security\Cryptography\X509Certificates\X509CertificateCollection
     */
    public function get_ClientCertificates() {}

    /**
     * @return \FluentFTP\FtpDataConnectionType
     */
    public function get_DataConnectionType() {}

    /**
     * @param \FluentFTP\FtpDataConnectionType $value
     * @return void
     */
    public function set_DataConnectionType($value) {}

    /**
     * @return bool
     */
    public function get_DisconnectWithQuit() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_DisconnectWithQuit($value) {}

    /**
     * @return bool
     */
    public function get_DisconnectWithShutdown() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_DisconnectWithShutdown($value) {}

    /**
     * @return int
     */
    public function get_ConnectTimeout() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_ConnectTimeout($value) {}

    /**
     * @return int
     */
    public function get_ReadTimeout() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_ReadTimeout($value) {}

    /**
     * @return int
     */
    public function get_DataConnectionConnectTimeout() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_DataConnectionConnectTimeout($value) {}

    /**
     * @return int
     */
    public function get_DataConnectionReadTimeout() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_DataConnectionReadTimeout($value) {}

    /**
     * @return bool
     */
    public function get_SocketKeepAlive() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_SocketKeepAlive($value) {}

    /**
     * @return \FluentFTP\FtpHashAlgorithm
     */
    public function get_HashAlgorithms() {}

    /**
     * @return \FluentFTP\FtpEncryptionMode
     */
    public function get_EncryptionMode() {}

    /**
     * @param \FluentFTP\FtpEncryptionMode $value
     * @return void
     */
    public function set_EncryptionMode($value) {}

    /**
     * @return bool
     */
    public function get_DataConnectionEncryption() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_DataConnectionEncryption($value) {}

    /**
     * @return \System\Security\Authentication\SslProtocols
     */
    public function get_SslProtocols() {}

    /**
     * @param \System\Security\Authentication\SslProtocols $value
     * @return void
     */
    public function set_SslProtocols($value) {}

    /**
     * @return \FluentFTP\FtpsBuffering
     */
    public function get_SslBuffering() {}

    /**
     * @param \FluentFTP\FtpsBuffering $value
     * @return void
     */
    public function set_SslBuffering($value) {}

    /**
     * @param \FluentFTP\FtpSslValidation $value
     * @return void
     */
    public function add_ValidateCertificate($value) {}

    /**
     * @param \FluentFTP\FtpSslValidation $value
     * @return void
     */
    public function remove_ValidateCertificate($value) {}

    /**
     * @return bool
     */
    public function get_ValidateAnyCertificate() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_ValidateAnyCertificate($value) {}

    /**
     * @return bool
     */
    public function get_ValidateCertificateRevocation() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_ValidateCertificateRevocation($value) {}

    /**
     * @return string
     */
    public function get_SystemType() {}

    /**
     * @return \FluentFTP\FtpServer
     */
    public function get_ServerType() {}

    /**
     * @return \FluentFTP\Servers\FtpBaseServer
     */
    public function get_ServerHandler() {}

    /**
     * @param \FluentFTP\Servers\FtpBaseServer $value
     * @return void
     */
    public function set_ServerHandler($value) {}

    /**
     * @return \FluentFTP\FtpOperatingSystem
     */
    public function get_ServerOS() {}

    /**
     * @return string
     */
    public function get_ConnectionType() {}

    /**
     * @return \FluentFTP\FtpReply
     */
    public function get_LastReply() {}

    /**
     * @return \FluentFTP\FtpDataType
     */
    public function get_ListingDataType() {}

    /**
     * @param \FluentFTP\FtpDataType $value
     * @return void
     */
    public function set_ListingDataType($value) {}

    /**
     * @return \FluentFTP\FtpParser
     */
    public function get_ListingParser() {}

    /**
     * @param \FluentFTP\FtpParser $value
     * @return void
     */
    public function set_ListingParser($value) {}

    /**
     * @return \System\Globalization\CultureInfo
     */
    public function get_ListingCulture() {}

    /**
     * @param \System\Globalization\CultureInfo $value
     * @return void
     */
    public function set_ListingCulture($value) {}

    /**
     * @return bool
     */
    public function get_RecursiveList() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_RecursiveList($value) {}

    /**
     * @return float
     */
    public function get_TimeZone() {}

    /**
     * @param float $value
     * @return void
     */
    public function set_TimeZone($value) {}

    /**
     * @return float
     */
    public function get_LocalTimeZone() {}

    /**
     * @param float $value
     * @return void
     */
    public function set_LocalTimeZone($value) {}

    /**
     * @return \FluentFTP\FtpDate
     */
    public function get_TimeConversion() {}

    /**
     * @param \FluentFTP\FtpDate $value
     * @return void
     */
    public function set_TimeConversion($value) {}

    /**
     * @return bool
     */
    public function get_BulkListing() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_BulkListing($value) {}

    /**
     * @return int
     */
    public function get_BulkListingLength() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_BulkListingLength($value) {}

    /**
     * @return int
     */
    public function get_TransferChunkSize() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_TransferChunkSize($value) {}

    /**
     * @return int
     */
    public function get_LocalFileBufferSize() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_LocalFileBufferSize($value) {}

    /**
     * @return int
     */
    public function get_RetryAttempts() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_RetryAttempts($value) {}

    /**
     * @return int
     */
    public function get_UploadRateLimit() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_UploadRateLimit($value) {}

    /**
     * @return int
     */
    public function get_DownloadRateLimit() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_DownloadRateLimit($value) {}

    /**
     * @return bool
     */
    public function get_DownloadZeroByteFiles() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_DownloadZeroByteFiles($value) {}

    /**
     * @return \FluentFTP\FtpDataType
     */
    public function get_UploadDataType() {}

    /**
     * @param \FluentFTP\FtpDataType $value
     * @return void
     */
    public function set_UploadDataType($value) {}

    /**
     * @return \FluentFTP\FtpDataType
     */
    public function get_DownloadDataType() {}

    /**
     * @param \FluentFTP\FtpDataType $value
     * @return void
     */
    public function set_DownloadDataType($value) {}

    /**
     * @return bool
     */
    public function get_UploadDirectoryDeleteExcluded() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_UploadDirectoryDeleteExcluded($value) {}

    /**
     * @return bool
     */
    public function get_DownloadDirectoryDeleteExcluded() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_DownloadDirectoryDeleteExcluded($value) {}

    /**
     * @return \FluentFTP\FtpDataType
     */
    public function get_FXPDataType() {}

    /**
     * @param \FluentFTP\FtpDataType $value
     * @return void
     */
    public function set_FXPDataType($value) {}

    /**
     * @return int
     */
    public function get_FXPProgressInterval() {}

    /**
     * @param int $value
     * @return void
     */
    public function set_FXPProgressInterval($value) {}

    /**
     * @return bool
     */
    public function get_SendHost() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_SendHost($value) {}

    /**
     * @return string
     */
    public function get_SendHostDomain() {}

    /**
     * @param string $value
     * @return void
     */
    public function set_SendHostDomain($value) {}

}
