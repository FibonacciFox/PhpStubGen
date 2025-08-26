<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlConnectionStringBuilder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a simple way to create and manage the contents of connection strings used by the  class.
 */
class SqlConnectionStringBuilder extends \System\Data\Common\DbConnectionStringBuilder
{
    /**
     * @var \System\Data\SqlClient\ApplicationIntent
     * Declares the application workload type when connecting to a database in an SQL Server Availability Group. You can set the value of this property with . For more information about SqlClient support for Always On Availability Groups, see SqlClient Support for High Availability, Disaster Recovery.
     */
    public $ApplicationIntent;

    /**
     * @var string
     * Gets or sets the name of the application associated with the connection string.
     */
    public $ApplicationName;

    /**
     * @var string
     * Gets or sets a string that contains the name of the primary data file. This includes the full path name of an attachable database.
     */
    public $AttachDBFilename;

    /**
     * @var int
     * The number of reconnections attempted after identifying that there was an idle connection failure. This must be an integer between 0 and 255. Default is 1. Set to 0 to disable reconnecting on idle connection failures. An  will be thrown if set to a value outside of the allowed range.
     */
    public $ConnectRetryCount;

    /**
     * @var int
     * Amount of time (in seconds) between each reconnection attempt after identifying that there was an idle connection failure. This must be an integer between 1 and 60. The default is 10 seconds. An  will be thrown if set to a value outside of the allowed range.
     */
    public $ConnectRetryInterval;

    /**
     * @var int
     * Gets or sets the length of time (in seconds) to wait for a connection to the server before terminating the attempt and generating an error.
     */
    public $ConnectTimeout;

    /**
     * @var string
     * Gets or sets the SQL Server Language record name.
     */
    public $CurrentLanguage;

    /**
     * @var string
     * Gets or sets the name or network address of the instance of SQL Server to connect to.
     */
    public $DataSource;

    /**
     * @var bool
     * Gets or sets a Boolean value that indicates whether SQL Server uses SSL encryption for all data sent between the client and server if the server has a certificate installed.
     */
    public $Encrypt;

    /**
     * @var bool
     * Gets or sets a Boolean value that indicates whether the SQL Server connection pooler automatically enlists the connection in the creation thread's current transaction context.
     */
    public $Enlist;

    /**
     * @var string
     * Gets or sets the name or address of the partner server to connect to if the primary server is down.
     */
    public $FailoverPartner;

    /**
     * @var string
     * Gets or sets the name of the database associated with the connection.
     */
    public $InitialCatalog;

    /**
     * @var bool
     * Gets or sets a Boolean value that indicates whether User ID and Password are specified in the connection (when ) or whether the current Windows account credentials are used for authentication (when ).
     */
    public $IntegratedSecurity;

    /**
     * @var \System\Collections\ICollection
     * Gets an  that contains the keys in the .
     */
    public $Keys;

    /**
     * @var int
     * Gets or sets the minimum time, in seconds, for the connection to live in the connection pool before being destroyed.
     */
    public $LoadBalanceTimeout;

    /**
     * @var int
     * Gets or sets the maximum number of connections allowed in the connection pool for this specific connection string.
     */
    public $MaxPoolSize;

    /**
     * @var int
     * Gets or sets the minimum number of connections allowed in the connection pool for this specific connection string.
     */
    public $MinPoolSize;

    /**
     * @var bool
     * When true, an application can maintain multiple active result sets (MARS). When false, an application must process or cancel all result sets from one batch before it can execute any other batch on that connection. For more information, see Multiple Active Result Sets (MARS).
     */
    public $MultipleActiveResultSets;

    /**
     * @var bool
     * If your application is connecting to an AlwaysOn availability group (AG) on different subnets, setting MultiSubnetFailover=true provides faster detection of and connection to the (currently) active server. For more information about SqlClient support for Always On Availability Groups, see SqlClient Support for High Availability, Disaster Recovery.
     */
    public $MultiSubnetFailover;

    /**
     * @var int
     * Gets or sets the size in bytes of the network packets used to communicate with an instance of SQL Server.
     */
    public $PacketSize;

    /**
     * @var string
     * Gets or sets the password for the SQL Server account.
     */
    public $Password;

    /**
     * @var bool
     * Gets or sets a Boolean value that indicates if security-sensitive information, such as the password, is not returned as part of the connection if the connection is open or has ever been in an open state.
     */
    public $PersistSecurityInfo;

    /**
     * @var bool
     * Gets or sets a Boolean value that indicates whether the connection will be pooled or explicitly opened every time that the connection is requested.
     */
    public $Pooling;

    /**
     * @var bool
     * Gets or sets a Boolean value that indicates whether replication is supported using the connection.
     */
    public $Replication;

    /**
     * @var string
     * Gets or sets a string value that indicates how the connection maintains its association with an enlisted  transaction.
     */
    public $TransactionBinding;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the channel will be encrypted while bypassing walking the certificate chain to validate trust.
     */
    public $TrustServerCertificate;

    /**
     * @var string
     * Gets or sets a string value that indicates the type system the application expects.
     */
    public $TypeSystemVersion;

    /**
     * @var string
     * Gets or sets the user ID to be used when connecting to SQL Server.
     */
    public $UserID;

    /**
     * @var bool
     * Gets or sets a value that indicates whether to redirect the connection from the default SQL Server Express instance to a runtime-initiated instance running under the account of the caller.
     */
    public $UserInstance;

    /**
     * @var \System\Collections\ICollection
     * Gets an  that contains the values in the .
     */
    public $Values;

    /**
     * @var string
     * Gets or sets the name of the workstation connecting to SQL Server.
     */
    public $WorkstationID;

    /**
     * Clears the contents of the  instance.
     * @return void
     */
    public function Clear() {}

    /**
     * Determines whether the  contains a specific key.
     * @param string $keyword The key to locate in the .
     * @return bool if the  contains an element that has the specified key; otherwise, .
     */
    public function ContainsKey($keyword) {}

    /**
     * Removes the entry with the specified key from the  instance.
     * @param string $keyword The key of the key/value pair to be removed from the connection string in this .
     * @return bool if the key existed within the connection string and was removed;  if the key did not exist.
     */
    public function Remove($keyword) {}

    /**
     * Indicates whether the specified key exists in this  instance.
     * @param string $keyword The key to locate in the .
     * @return bool if the  contains an entry with the specified key; otherwise, .
     */
    public function ShouldSerialize($keyword) {}

}
