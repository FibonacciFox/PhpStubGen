<?php
declare(strict_types=1);

namespace Microsoft\SqlServer\Server;

/**
 * Stub generated from .NET type Microsoft.SqlServer.Server.SqlUserDefinedAggregateAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Indicates that the type should be registered as a user-defined aggregate. The properties on the attribute reflect the physical attributes used when the type is registered with SQL Server. This class cannot be inherited.
 */
class SqlUserDefinedAggregateAttribute extends \System\Attribute
{
    /**
     * @var \Microsoft\SqlServer\Server\Format
     * The serialization format as a .
     */
    public $Format;

    /**
     * @var bool
     * Indicates whether the aggregate is invariant to duplicates.
     */
    public $IsInvariantToDuplicates;

    /**
     * @var bool
     * Indicates whether the aggregate is invariant to nulls.
     */
    public $IsInvariantToNulls;

    /**
     * @var bool
     * Indicates whether the aggregate is invariant to order.
     */
    public $IsInvariantToOrder;

    /**
     * @var bool
     * Indicates whether the aggregate returns  if no values have been accumulated.
     */
    public $IsNullIfEmpty;

    /**
     * @var int
     * The maximum size, in bytes, of the aggregate instance.
     */
    public $MaxByteSize;

    /**
     * @var string
     * The name of the aggregate.
     */
    public $Name;

}
