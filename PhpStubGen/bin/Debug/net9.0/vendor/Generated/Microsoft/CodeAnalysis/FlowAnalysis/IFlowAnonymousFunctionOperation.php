<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.IFlowAnonymousFunctionOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an anonymous function operation in context of a .  Current usage: (1) C# lambda expression. (2) VB anonymous delegate expression.  A  for the body of the anonymous function is available from the enclosing .
 */
interface IFlowAnonymousFunctionOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $Symbol Symbol of the anonymous function.
     */
}
