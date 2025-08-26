<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlConnectionStringBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * allows you to construct a MySQL connection string by setting properties on the builder then reading the  property.
 */
class MySqlConnectionStringBuilder extends \System\Data\Common\DbConnectionStringBuilder
{
    /**
     * @var string
     * The host name or network address of the MySQL Server to which to connect. Multiple hosts can be specified in a comma-delimited list.On Unix-like systems, this can be a fully qualified path to a MySQL socket file, which will cause a Unix socket to be used instead of a TCP/IP socket. Only a single socket name can be specified.
     */
    public $Server;

    /**
     * @var int
     * The TCP port on which MySQL Server is listening for connections.
     */
    public $Port;

    /**
     * @var string
     * The MySQL user ID.
     */
    public $UserID;

    /**
     * @var string
     * The password for the MySQL user.
     */
    public $Password;

    /**
     * @var string
     * (Optional) The case-sensitive name of the initial database to use. This may be required if the MySQL user account only has access rights to particular databases on the server.
     */
    public $Database;

    /**
     * @var \MySqlConnector\MySqlLoadBalance
     * Specifies how load is distributed across backend servers.
     */
    public $LoadBalance;

    /**
     * @var \MySqlConnector\MySqlConnectionProtocol
     * The protocol to use to connect to the MySQL Server.
     */
    public $ConnectionProtocol;

    /**
     * @var string
     * The name of the Windows named pipe to use to connect to the server. You must also set  to  to used named pipes.
     */
    public $PipeName;

    /**
     * @var \MySqlConnector\MySqlSslMode
     * Whether to use SSL/TLS when connecting to the MySQL server.
     */
    public $SslMode;

    /**
     * @var string
     * The path to a certificate file in PKCS #12 (.pfx) format containing a bundled Certificate and Private Key used for mutual authentication.
     */
    public $CertificateFile;

    /**
     * @var string
     * The password for the certificate specified using the  option. Not required if the certificate file is not password protected.
     */
    public $CertificatePassword;

    /**
     * @var string
     * The path to the client’s SSL certificate file in PEM format.  must also be specified, and  should not be.
     */
    public $SslCert;

    /**
     * @var string
     * The path to the client’s SSL private key in PEM format.  must also be specified, and  should not be.
     */
    public $SslKey;

    /**
     * @var string
     * Use  instead.
     */
    public $CACertificateFile;

    /**
     * @var string
     * The path to a CA certificate file in a PEM Encoded (.pem) format. This should be used with a value for the  property of  or  to enable verification of a CA certificate that is not trusted by the operating system’s certificate store.
     */
    public $SslCa;

    /**
     * @var \MySqlConnector\MySqlCertificateStoreLocation
     * Uses a certificate from the specified Certificate Store on the machine. The default value of  means the certificate store is not used; a value of  or  uses the specified store.
     */
    public $CertificateStoreLocation;

    /**
     * @var string
     * Specifies which certificate should be used from the Certificate Store specified in . This option must be used to indicate which certificate in the store should be used for authentication.
     */
    public $CertificateThumbprint;

    /**
     * @var string
     * The TLS versions which may be used during TLS negotiation, or empty to use OS defaults.
     */
    public $TlsVersion;

    /**
     * @var string
     * The TLS cipher suites which may be used during TLS negotiation. The default value (the empty string) allows the OS to determine the TLS cipher suites to use; this is the recommended setting.
     */
    public $TlsCipherSuites;

    /**
     * @var bool
     * Enables connection pooling.
     */
    public $Pooling;

    /**
     * @var int
     * The maximum lifetime (in seconds) for any connection, or 0 for no lifetime limit.
     */
    public $ConnectionLifeTime;

    /**
     * @var bool
     * Whether connections are reset when being retrieved from the pool.
     */
    public $ConnectionReset;

    /**
     * @var int
     * This option is no longer supported.
     */
    public $ConnectionIdlePingTime;

    /**
     * @var int
     * The amount of time (in seconds) that a connection can remain idle in the pool.
     */
    public $ConnectionIdleTimeout;

    /**
     * @var bool
     * This option is no longer supported.
     */
    public $DeferConnectionReset;

    /**
     * @var int
     * The minimum number of connections to leave in the pool if  is reached.
     */
    public $MinimumPoolSize;

    /**
     * @var int
     * The maximum number of connections allowed in the pool.
     */
    public $MaximumPoolSize;

    /**
     * @var bool
     * Allows the LOAD DATA LOCAL command to request files from the client.
     */
    public $AllowLoadLocalInfile;

    /**
     * @var bool
     * Allows the client to automatically request the RSA public key from the server.
     */
    public $AllowPublicKeyRetrieval;

    /**
     * @var bool
     * Allows user-defined variables (prefixed with @) to be used in SQL statements.
     */
    public $AllowUserVariables;

    /**
     * @var bool
     * Returns DATETIME fields as  objects instead of  objects.
     */
    public $AllowZeroDateTime;

    /**
     * @var string
     * Sets the program_name connection attribute passed to MySQL Server.
     */
    public $ApplicationName;

    /**
     * @var bool
     * Automatically enlists this connection in any active .
     */
    public $AutoEnlist;

    /**
     * @var string
     * Supported for backwards compatibility; MySqlConnector always uses utf8mb4.
     */
    public $CharacterSet;

    /**
     * @var int
     * The length of time (in seconds) to wait for a connection to the server before terminating the attempt and generating an error. The default value is 15.
     */
    public $ConnectionTimeout;

    /**
     * @var bool
     * Whether invalid DATETIME fields should be converted to .
     */
    public $ConvertZeroDateTime;

    /**
     * @var \MySqlConnector\MySqlDateTimeKind
     * The  to use when deserializing DATETIME values.
     */
    public $DateTimeKind;

    /**
     * @var int
     * The length of time (in seconds) each command can execute before the query is cancelled on the server, or zero to disable timeouts.
     */
    public $DefaultCommandTimeout;

    /**
     * @var int
     * The length of time (in seconds) to wait for a query to be canceled when  expires, or zero for no timeout.
     */
    public $CancellationTimeout;

    /**
     * @var bool
     * Forces all async methods to execute synchronously. This can be useful for debugging.
     */
    public $ForceSynchronous;

    /**
     * @var \MySqlConnector\MySqlGuidFormat
     * Determines which column type (if any) should be read as a .
     */
    public $GuidFormat;

    /**
     * @var bool
     * Does not check the  property for validity when executing a command.
     */
    public $IgnoreCommandTransaction;

    /**
     * @var bool
     * Ignores calls to  and PrepareAsync.
     */
    public $IgnorePrepare;

    /**
     * @var bool
     * Instructs the MySQL server that this is an interactive session.
     */
    public $InteractiveSession;

    /**
     * @var int
     * TCP Keepalive idle time (in seconds), or 0 to use OS defaults.
     */
    public $Keepalive;

    /**
     * @var bool
     * Doesn't escape backslashes in string parameters. For use with the NO_BACKSLASH_ESCAPES MySQL server mode.
     */
    public $NoBackslashEscapes;

    /**
     * @var bool
     * Use the  property instead.
     */
    public $OldGuids;

    /**
     * @var bool
     * If true, preserves security-sensitive information in the connection string retrieved from any open .
     */
    public $PersistSecurityInfo;

    /**
     * @var \MySqlConnector\MySqlServerRedirectionMode
     * Whether to use server redirection.
     */
    public $ServerRedirectionMode;

    /**
     * @var string
     * The path to a file containing the server's RSA public key.
     */
    public $ServerRsaPublicKeyFile;

    /**
     * @var string
     * The server’s Service Principal Name (for auth_gssapi_client authentication).
     */
    public $ServerSPN;

    /**
     * @var bool
     * Returns TINYINT(1) fields as  values.
     */
    public $TreatTinyAsBoolean;

    /**
     * @var bool
     * Report changed rows instead of found rows.
     */
    public $UseAffectedRows;

    /**
     * @var bool
     * Compress packets sent to and from the server.
     */
    public $UseCompression;

    /**
     * @var bool
     * Use XA transactions to implement  distributed transactions.
     */
    public $UseXaTransactions;

    /**
     * Whether this  contains a set option with the specified name.
     * @param string $keyword The option name.
     * @return bool true if an option with that name is set; otherwise, false.
     */
    public function ContainsKey($keyword) {}

    /**
     * Removes the option with the specified name.
     * @param string $keyword The option name.
     * @return bool
     */
    public function Remove($keyword) {}

}
