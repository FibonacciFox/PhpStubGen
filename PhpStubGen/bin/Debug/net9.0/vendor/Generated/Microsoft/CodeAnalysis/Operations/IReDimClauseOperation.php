<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IReDimClauseOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an individual clause of an  to re-allocate storage space for a single array variable.  Current usage: (1) VB ReDim clause.
 */
interface IReDimClauseOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Operand Operand whose storage space needs to be re-allocated.
     */
}
