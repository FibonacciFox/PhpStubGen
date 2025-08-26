<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IDelegateCreationOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a delegate creation. This is created whenever a new delegate is created.  Current usage: (1) C# delegate creation expression. (2) VB delegate creation expression.
 */
interface IDelegateCreationOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IOperation $Target The lambda or method binding that this delegate is created from.
     */
}
