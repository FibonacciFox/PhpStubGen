<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IInvocationOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an invocation of a method.  Current usage: (1) C# method invocation expression. (2) C# collection element initializer. For example, in the following collection initializer: new C() { 1, 2, 3 }, we will have 3  nodes, each of which will be a call to the corresponding Add method with either 1, 2, 3 as the argument. (3) VB method invocation expression. (4) VB collection element initializer. Similar to the C# example, New C() From {1, 2, 3} will have 3 nodes with 1, 2, and 3 as their arguments, respectively.
 */
interface IInvocationOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $TargetMethod Method to be invoked.
     * @property \Microsoft\CodeAnalysis\IOperation $Instance 'This' or 'Me' instance to be supplied to the method, or null if the method is static.
     * @property bool $IsVirtual True if the invocation uses a virtual mechanism, and false otherwise.
     */
}
