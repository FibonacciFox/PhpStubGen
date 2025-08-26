<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IWithOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents cloning of an object instance.  Current usage: (1) C# with expression.
 */
interface IWithOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Operand Operand to be cloned.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $CloneMethod Clone method to be invoked on the value.
     * @property \Microsoft\CodeAnalysis\Operations\IObjectOrCollectionInitializerOperation $Initializer With collection initializer.
     */
}
