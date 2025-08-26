<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ILabeledOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an operation with a label.  Current usage: (1) C# labeled statement. (2) VB label statement.
 */
interface ILabeledOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\ILabelSymbol $Label Label that can be the target of branches.
     * @property \Microsoft\CodeAnalysis\IOperation $Operation Operation that has been labeled. In VB, this is always null.
     */
}
