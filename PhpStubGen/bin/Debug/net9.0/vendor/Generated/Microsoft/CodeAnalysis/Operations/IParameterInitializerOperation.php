<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IParameterInitializerOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an initialization of a parameter at the point of declaration.  Current usage: (1) C# parameter initializer with equals value clause. (2) VB parameter initializer with equals value clause.
 */
interface IParameterInitializerOperation extends \Microsoft\CodeAnalysis\Operations\ISymbolInitializerOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IParameterSymbol $Parameter Initialized parameter.
     */
}
