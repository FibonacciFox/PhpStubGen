<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ITryOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a try operation for exception handling code with a body, catch clauses and a finally handler.  Current usage: (1) C# try statement. (2) VB Try statement.
 */
interface ITryOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\IBlockOperation $Body Body of the try, over which the handlers are active.
     * @property \Microsoft\CodeAnalysis\Operations\IBlockOperation $Finally Finally handler of the try.
     * @property \Microsoft\CodeAnalysis\ILabelSymbol $ExitLabel Exit label for the try. This will always be null for C#.
     */
}
