<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IMethodBodyBaseOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a method body operation.  Current usage: (1) C# method body
 */
interface IMethodBodyBaseOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\IBlockOperation $BlockBody Method body corresponding to BaseMethodDeclarationSyntax.Body or AccessorDeclarationSyntax.Body
     * @property \Microsoft\CodeAnalysis\Operations\IBlockOperation $ExpressionBody Method body corresponding to BaseMethodDeclarationSyntax.ExpressionBody or AccessorDeclarationSyntax.ExpressionBody
     */
}
