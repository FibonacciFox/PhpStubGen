<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IConditionalAccessOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a conditionally accessed operation. Note that  is used to refer to the value of  within .  Current usage: (1) C# conditional access expression (? or ?. operator). (2) VB conditional access expression (? or ?. operator).
 */
interface IConditionalAccessOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Operation Operation that will be evaluated and accessed if non null.
     * @property \Microsoft\CodeAnalysis\IOperation $WhenNotNull Operation to be evaluated if  is non null.
     */
}
