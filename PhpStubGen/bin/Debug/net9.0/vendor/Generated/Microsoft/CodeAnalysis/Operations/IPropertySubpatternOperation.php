<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IPropertySubpatternOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an element of a property subpattern, which identifies a member to be matched and the pattern to match it against.
 */
interface IPropertySubpatternOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Member The member being matched in a property subpattern.  This can be a in non-error cases, or an  in error cases.
     * @property \Microsoft\CodeAnalysis\Operations\IPatternOperation $Pattern The pattern to which the member is matched in a property subpattern.
     */
}
