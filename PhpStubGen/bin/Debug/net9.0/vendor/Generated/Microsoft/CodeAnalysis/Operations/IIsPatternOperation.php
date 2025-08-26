<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IIsPatternOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an operation that tests if a value matches a specific pattern.  Current usage: (1) C# is pattern expression. For example, "x is int i".
 */
interface IIsPatternOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Value Underlying operation to test.
     * @property \Microsoft\CodeAnalysis\Operations\IPatternOperation $Pattern Pattern.
     */
}
