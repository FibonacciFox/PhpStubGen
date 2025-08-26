<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IObjectCreationOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents creation of an object instance.  Current usage: (1) C# new expression. (2) VB New expression.
 */
interface IObjectCreationOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $Constructor Constructor to be invoked on the created instance.
     * @property \Microsoft\CodeAnalysis\Operations\IObjectOrCollectionInitializerOperation $Initializer Object or collection initializer, if any.
     */
}
