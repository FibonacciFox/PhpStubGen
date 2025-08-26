<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IUsingOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  of operations that are executed while using disposable .  Current usage: (1) C# using statement. (2) VB Using statement.
 */
interface IUsingOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Resources Declaration introduced or resource held by the using.
     * @property \Microsoft\CodeAnalysis\IOperation $Body Body of the using, over which the resources of the using are maintained.
     * @property bool $IsAsynchronous Whether this using is asynchronous. Always false for VB.
     */
}
