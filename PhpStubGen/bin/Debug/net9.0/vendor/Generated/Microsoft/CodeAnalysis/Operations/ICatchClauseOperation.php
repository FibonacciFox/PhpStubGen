<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ICatchClauseOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a catch clause.  Current usage: (1) C# catch clause. (2) VB Catch clause.
 */
interface ICatchClauseOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $ExceptionDeclarationOrExpression Optional source for exception. This could be any of the following operation: 1. Declaration for the local catch variable bound to the caught exception (C# and VB) OR 2. Null, indicating no declaration or expression (C# and VB) 3. Reference to an existing local or parameter (VB) OR 4. Other expression for error scenarios (VB)
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $ExceptionType Type of the exception handled by the catch clause.
     * @property \Microsoft\CodeAnalysis\IOperation $Filter Filter operation to be executed to determine whether to handle the exception.
     * @property \Microsoft\CodeAnalysis\Operations\IBlockOperation $Handler Body of the exception handler.
     */
}
