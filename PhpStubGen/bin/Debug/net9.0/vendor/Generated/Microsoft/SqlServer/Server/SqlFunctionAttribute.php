<?php
declare(strict_types=1);

namespace Microsoft\SqlServer\Server;

/**
 * Stub generated from .NET type Microsoft.SqlServer.Server.SqlFunctionAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used to mark a method definition of a user-defined aggregate as a function in SQL Server. The properties on the attribute reflect the physical characteristics used when the type is registered with SQL Server.
 */
class SqlFunctionAttribute extends \System\Attribute
{
    /**
     * @var \Microsoft\SqlServer\Server\DataAccessKind
     * Indicates whether the function involves access to user data stored in the local instance of SQL Server.
     */
    public $DataAccess;

    /**
     * @var string
     * The name of a method in the same class which is used to fill a row of data in the table returned by the table-valued function.
     */
    public $FillRowMethodName;

    /**
     * @var bool
     * Indicates whether the user-defined function is deterministic.
     */
    public $IsDeterministic;

    /**
     * @var bool
     * Indicates whether the function involves imprecise computations, such as floating point operations.
     */
    public $IsPrecise;

    /**
     * @var string
     * The name under which the function should be registered in SQL Server.
     */
    public $Name;

    /**
     * @var \Microsoft\SqlServer\Server\SystemDataAccessKind
     * Indicates whether the function requires access to data stored in the system catalogs or virtual system tables of SQL Server.
     */
    public $SystemDataAccess;

    /**
     * @var string
     * A string that represents the table definition of the results, if the method is used as a table-valued function (TVF).
     */
    public $TableDefinition;

}
