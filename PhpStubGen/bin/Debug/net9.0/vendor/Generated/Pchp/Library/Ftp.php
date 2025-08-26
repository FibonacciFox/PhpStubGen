<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.Ftp
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Class implements client access to files servers speaking the File Transfer Protocol (FTP)
 */
abstract class Ftp
{
    /**
     * Opens an FTP connection to the specified host.
     * @param string $host The FTP server address. This parameter shouldn't have any trailing slashes and shouldn't be prefixed with ftp://.
     * @param int $port This parameter specifies an alternate port to connect to. If it is omitted or set to zero, then the default FTP port, 21, will be used.
     * @param int $timeout This parameter specifies the timeout in seconds for all subsequent network operations. If omitted, the default value is 90 seconds.
     * @return \Pchp\Core\PhpResource Returns a FTP stream on success or FALSE on error.
     */
    public static function ftp_connect($host, $port = null, $timeout = null) {}

    /**
     * Requests execution of a command on the FTP server.
     * @param \Pchp\Core\PhpResource $ftp_stream
     * @param string $command
     * @return bool
     */
    public static function ftp_exec($ftp_stream, $command) {}

    /**
     * Opens an explicit SSL-FTP connection to the specified host.
     * @param string $host The FTP server address. This parameter shouldn't have any trailing slashes and shouldn't be prefixed with ftp://.
     * @param int $port This parameter specifies an alternate port to connect to. If it is omitted or set to zero, then the default FTP port, 21, will be used.
     * @param int $timeout This parameter specifies the timeout for all subsequent network operations. If omitted, the default value is 90 seconds.
     * @return \Pchp\Core\PhpResource Returns a SSL-FTP stream on success or FALSE on error.
     */
    public static function ftp_ssl_connect($host, $port = null, $timeout = null) {}

    /**
     * Logs in to the given FTP stream.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $username The username (USER).
     * @param string $password The password (PASS).
     * @return bool Returns TRUE on success or FALSE on failure. If login fails, PHP will also throw a warning.
     */
    public static function ftp_login($ftp_stream, $username, $password) {}

    /**
     * Stores a local file on the FTP server.
     * @param \Pchp\Core\Context $context Runtime context.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $remote_file The remote file path.
     * @param string $local_file The local file path.
     * @param int $mode The transfer mode. Must be either  or .
     * @param int $startpos Not Supported
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_put($context, $ftp_stream, $remote_file, $local_file, $mode = null, $startpos = null) {}

    /**
     * Closes the given link identifier and releases the resource.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_close($ftp_stream) {}

    /**
     * Deletes the file specified by path from the FTP server.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $path The file to delete.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_delete($ftp_stream, $path) {}

    /**
     * Removes the specified directory on the FTP server.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $path The directory to delete. This must be either an absolute or relative path to an empty directory.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_rmdir($ftp_stream, $path) {}

    /**
     * Creates the specified directory on the FTP server.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $directory The name of the directory that will be created.
     * @return string Returns the newly created directory name on success or FALSE on error.
     */
    public static function ftp_mkdir($ftp_stream, $directory) {}

    /**
     * Changes the current directory to the specified one.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $directory The target directory.
     * @return bool Returns TRUE on success or FALSE on failure. If changing directory fails, PHP will also throw a warning.
     */
    public static function ftp_chdir($ftp_stream, $directory) {}

    /**
     * Renames a file or a directory on the FTP server
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $oldname The old file/directory name.
     * @param string $newname The new name.
     * @return bool Returns TRUE on success or FALSE on failure. Upon failure (such as attempting to rename a non-existent file), an E_WARNING error will be emitted.
     */
    public static function ftp_rename($ftp_stream, $oldname, $newname) {}

    /**
     * Returns the current directory name
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @return string Returns the current directory name or FALSE on error.
     */
    public static function ftp_pwd($ftp_stream) {}

    /**
     * This function returns the value for the requested option from the specified FTP connection.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param int $option Currently, the following options are supported: FTP_TIMEOUT_SEC, FTP_AUTOSEEK, FTP_USEPASVADDRESS
     * @return \Pchp\Core\PhpValue Returns the value on success or FALSE if the given option is not supported. In the latter case, a warning message is also thrown.
     */
    public static function ftp_get_option($ftp_stream, $option) {}

    /**
     * This function controls various runtime options for the specified FTP stream.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param int $option Currently, the following options are supported:FTP_TIMEOUT_SEC, FTP_AUTOSEEK, FTP_USEPASVADDRESS
     * @param \Pchp\Core\PhpValue $value This parameter depends on which option is chosen to be altered.
     * @return bool Returns TRUE if the option could be set; FALSE if not. A warning message will be thrown if the option is not supported or the passed value doesn't match the expected value for the given option.
     */
    public static function ftp_set_option($ftp_stream, $option, $value) {}

    /**
     * Returns the size of the given file in bytes.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $remote_file The remote file.
     * @return int Returns the file size on success, or -1 on error.
     */
    public static function ftp_size($ftp_stream, $remote_file) {}

    /**
     * Turns on or off passive mode. In passive mode, data connections are initiated by the client, rather than by the server. It may be needed if the client is behind firewall. Can only be called after a successful login or otherwise it will fail.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param bool $pasv If TRUE, the passive mode is turned on, else it's turned off.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_pasv($ftp_stream, $pasv) {}

    /**
     * Sets the permissions on the specified remote file to mode.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param int $mode The new permissions, given as an octal value.
     * @param string $filename The remote file.
     * @return int Returns the new file permissions on success or FALSE on error.
     */
    public static function ftp_chmod($ftp_stream, $mode, $filename) {}

    /**
     * Returns the system type identifier of the remote FTP server.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @return string Returns the remote system type, or FALSE on error.
     */
    public static function ftp_systype($ftp_stream) {}

    /**
     * Returns a list of files in the given directory
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $directory The directory to be listed.
     * @return \Pchp\Core\PhpArray Returns an array of filenames from the specified directory on success or FALSE on error.
     */
    public static function ftp_nlist($ftp_stream, $directory) {}

    /**
     * Returns the last modified time of the given file (does not work with directories.)
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $remote_file The file from which to extract the last modification time.
     * @return int Returns the last modified time as a Unix timestamp on success, or -1 on error.
     */
    public static function ftp_mdtm($ftp_stream, $remote_file) {}

    /**
     * executes the FTP LIST command, and returns the result as an array.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $directory The directory path. May include arguments for the LIST command.
     * @param bool $recursive If set to TRUE, the issued command will be LIST -R.
     * @return \Pchp\Core\PhpArray Returns an array where each element corresponds to one line of text. Returns FALSE when passed directory is invalid.
     */
    public static function ftp_rawlist($ftp_stream, $directory, $recursive = null) {}

    /**
     * Retrieves remote_file from the FTP server, and writes it to the given file pointer.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param \Pchp\Core\PhpResource $handle An open file pointer in which we store the data.
     * @param string $remotefile The remote file path.
     * @param int $mode The transfer mode. Must be either FTP_ASCII or FTP_BINARY.
     * @param int $resumepos The position in the remote file to start downloading from.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_fget($ftp_stream, $handle, $remotefile, $mode = null, $resumepos = null) {}

    /**
     * Uploads the data from a file pointer to a remote file on the FTP server.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $remote_file The remote file path.
     * @param \Pchp\Core\PhpResource $handle An open file pointer on the local file. Reading stops at end of file.
     * @param int $mode The transfer mode. Must be either FTP_ASCII or FTP_BINARY.
     * @param int $startpos Not Supported
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_fput($ftp_stream, $remote_file, $handle, $mode = null, $startpos = null) {}

    /**
     * Sends a SITE command to the server
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $command The SITE command. Note that this parameter isn't escaped so there may be some issues with filenames containing spaces and other characters.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_site($ftp_stream, $command) {}

    /**
     * Append the contents of a file to another file on the FTP server
     * @param \Pchp\Core\Context $context
     * @param \Pchp\Core\PhpResource $ftp_stream
     * @param string $remote_file
     * @param string $local_file
     * @param int $mode
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_append($context, $ftp_stream, $remote_file, $local_file, $mode = null) {}

    /**
     * Changes to the parent directory
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_cdup($ftp_stream) {}

    /**
     * Returns a list of files in the given directory
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $directory The directory to be listed.
     * @return \Pchp\Core\PhpArray Returns an array of arrays with file infos from the specified directory on success or FALSE on error.
     */
    public static function ftp_mlsd($ftp_stream, $directory) {}

    /**
     * Alias of ftp_close()
     * @param \Pchp\Core\PhpResource $ftp_stream
     * @return bool
     */
    public static function ftp_quit($ftp_stream) {}

    /**
     * Sends an arbitrary command to an FTP server
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $command The command to execute.
     * @return \Pchp\Core\PhpArray Returns the server's response as an array of strings. No parsing is performed on the response string, nor does ftp_raw() determine if the command succeeded.
     */
    public static function ftp_raw($ftp_stream, $command) {}

    /**
     * Retrieves a remote file from the FTP server, and saves it into a local file.
     * @param \Pchp\Core\Context $ctx Context of script
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $local_file The local file path (will be overwritten if the file already exists).
     * @param string $remote_file The remote file path.
     * @param int $mode The transfer mode. Must be either FTP_ASCII or FTP_BINARY.
     * @param int $resumepos The position in the remote file to start downloading from.
     * @return bool Returns TRUE on success or FALSE on failure.
     */
    public static function ftp_get($ctx, $ftp_stream, $local_file, $remote_file, $mode = null, $resumepos = null) {}

    /**
     * Continues retrieving/sending a file non-blocking.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @return int Returns FTP_FAILED or FTP_FINISHED or FTP_MOREDATA.
     */
    public static function ftp_nb_continue($ftp_stream) {}

    /**
     * Stores a file on the FTP server (non-blocking)
     * @param \Pchp\Core\Context $ctx Context of script.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $remote_file The remote file path.
     * @param string $local_file The local file path.
     * @param int $mode The transfer mode. Must be either FTP_ASCII or FTP_BINARY.
     * @param int $startpos The position in the remote file to start uploading to.
     * @return int Returns FTP_FAILED or FTP_FINISHED or FTP_MOREDATA.
     */
    public static function ftp_nb_put($ctx, $ftp_stream, $remote_file, $local_file, $mode = null, $startpos = null) {}

    /**
     * Stores a file from an open file to the FTP server (non-blocking)
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $remote_file The remote file path.
     * @param \Pchp\Core\PhpResource $handle An open file pointer on the local file. Reading stops at end of file.
     * @param int $mode The transfer mode. Must be either FTP_ASCII or FTP_BINARY.
     * @param int $startpos The position in the remote file to start uploading to.
     * @return int Returns FTP_FAILED or FTP_FINISHED or FTP_MOREDATA.
     */
    public static function ftp_nb_fput($ftp_stream, $remote_file, $handle, $mode = null, $startpos = null) {}

    /**
     * Retrieves a file from the FTP server and writes it to a local file (non-blocking).
     * @param \Pchp\Core\Context $ctx Constext of script.
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param string $local_file The local file path (will be overwritten if the file already exists).
     * @param string $remote_file The remote file path.
     * @param int $mode The transfer mode. Must be either FTP_ASCII or FTP_BINARY.
     * @param int $resumepos The position in the remote file to start downloading from.
     * @return int Returns FTP_FAILED or FTP_FINISHED or FTP_MOREDATA.
     */
    public static function ftp_nb_get($ctx, $ftp_stream, $local_file, $remote_file, $mode = null, $resumepos = null) {}

    /**
     * Retrieves a file from the FTP server and writes it to a local file (non-blocking).
     * @param \Pchp\Core\PhpResource $ftp_stream The link identifier of the FTP connection.
     * @param \Pchp\Core\PhpResource $handle An open file pointer in which we store the data.
     * @param string $remote_file The remote file path.
     * @param int $mode The transfer mode. Must be either FTP_ASCII or FTP_BINARY.
     * @param int $resumepos The position in the remote file to start downloading from.
     * @return int Returns FTP_FAILED or FTP_FINISHED or FTP_MOREDATA.
     */
    public static function ftp_nb_fget($ftp_stream, $handle, $remote_file, $mode = null, $resumepos = null) {}

}
