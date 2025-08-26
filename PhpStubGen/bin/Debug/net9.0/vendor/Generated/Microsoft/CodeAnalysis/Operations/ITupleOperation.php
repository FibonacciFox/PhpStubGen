<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ITupleOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a tuple with one or more elements.  Current usage: (1) C# tuple expression. (2) VB tuple expression.
 */
interface ITupleOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $NaturalType Natural type of the tuple, or null if tuple doesn't have a natural type. Natural type can be different from  depending on the conversion context, in which the tuple is used.
     */
}
