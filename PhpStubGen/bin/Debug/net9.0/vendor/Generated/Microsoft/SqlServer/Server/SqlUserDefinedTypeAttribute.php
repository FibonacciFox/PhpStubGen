<?php
declare(strict_types=1);

namespace Microsoft\SqlServer\Server;

/**
 * Stub generated from .NET type Microsoft.SqlServer.Server.SqlUserDefinedTypeAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Used to mark a type definition in an assembly as a user-defined type (UDT) in SQL Server. The properties on the attribute reflect the physical characteristics used when the type is registered with SQL Server. This class cannot be inherited.
 */
class SqlUserDefinedTypeAttribute extends \System\Attribute
{
    /**
     * @var \Microsoft\SqlServer\Server\Format
     * The serialization format as a .
     */
    public $Format;

    /**
     * @var bool
     * Indicates whether the user-defined type is byte ordered.
     */
    public $IsByteOrdered;

    /**
     * @var bool
     * Indicates whether all instances of this user-defined type are the same length.
     */
    public $IsFixedLength;

    /**
     * @var int
     * The maximum size of the instance, in bytes.
     */
    public $MaxByteSize;

    /**
     * @var string
     * The SQL Server name of the user-defined type.
     */
    public $Name;

    /**
     * @var string
     * The name of the method used to validate instances of the user-defined type.
     */
    public $ValidationMethodName;

}
