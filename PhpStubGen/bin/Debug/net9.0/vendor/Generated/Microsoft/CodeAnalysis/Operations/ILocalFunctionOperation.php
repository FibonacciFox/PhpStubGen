<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ILocalFunctionOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a local function defined within a method.  Current usage: (1) C# local function statement.
 */
interface ILocalFunctionOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $Symbol Local function symbol.
     * @property \Microsoft\CodeAnalysis\Operations\IBlockOperation $Body Body of the local function.
     * @property \Microsoft\CodeAnalysis\Operations\IBlockOperation $IgnoredBody An extra body for the local function, if both a block body and expression body are specified in source.
     */
}
