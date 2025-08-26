<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IAnonymousFunctionOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an anonymous function operation.  Current usage: (1) C# lambda expression. (2) VB anonymous delegate expression.
 */
interface IAnonymousFunctionOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $Symbol Symbol of the anonymous function.
     * @property \Microsoft\CodeAnalysis\Operations\IBlockOperation $Body Body of the anonymous function.
     */
}
