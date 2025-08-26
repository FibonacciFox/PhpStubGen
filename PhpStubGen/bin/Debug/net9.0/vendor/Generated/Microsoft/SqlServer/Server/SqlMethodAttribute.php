<?php
declare(strict_types=1);

namespace Microsoft\SqlServer\Server;

/**
 * Stub generated from .NET type Microsoft.SqlServer.Server.SqlMethodAttribute
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Indicates the determinism and data access properties of a method or property on a user-defined type (UDT). The properties on the attribute reflect the physical characteristics that are used when the type is registered with SQL Server.
 */
class SqlMethodAttribute extends \Microsoft\SqlServer\Server\SqlFunctionAttribute
{
    /**
     * @var bool
     * Indicates whether SQL Server should invoke the method on null instances.
     */
    public $InvokeIfReceiverIsNull;

    /**
     * @var bool
     * Indicates whether a method on a user-defined type (UDT) is a mutator.
     */
    public $IsMutator;

    /**
     * @var bool
     * Indicates whether the method on a user-defined type (UDT) is called when  input arguments are specified in the method invocation.
     */
    public $OnNullCall;

}
