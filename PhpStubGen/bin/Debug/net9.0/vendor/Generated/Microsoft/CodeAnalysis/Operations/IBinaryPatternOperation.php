<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IBinaryPatternOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a binary ("and" or "or") pattern.  Current usage: (1) C# "and" and "or" patterns.
 */
interface IBinaryPatternOperation extends \Microsoft\CodeAnalysis\Operations\IPatternOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\BinaryOperatorKind $OperatorKind Kind of binary pattern; either  or .
     * @property \Microsoft\CodeAnalysis\Operations\IPatternOperation $LeftPattern The pattern on the left.
     * @property \Microsoft\CodeAnalysis\Operations\IPatternOperation $RightPattern The pattern on the right.
     */
}
