<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IVariableDeclaratorOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single variable declarator and initializer.
 */
interface IVariableDeclaratorOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\ILocalSymbol $Symbol Symbol declared by this variable declaration
     * @property \Microsoft\CodeAnalysis\Operations\IVariableInitializerOperation $Initializer Optional initializer of the variable.
     */
}
