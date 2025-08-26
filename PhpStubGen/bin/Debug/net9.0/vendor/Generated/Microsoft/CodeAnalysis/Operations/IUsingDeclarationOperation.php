<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IUsingDeclarationOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents using variable declaration, with scope spanning across the parent .  Current Usage: (1) C# using declaration (1) C# asynchronous using declaration
 */
interface IUsingDeclarationOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\IVariableDeclarationGroupOperation $DeclarationGroup The variables declared by this using declaration.
     * @property bool $IsAsynchronous True if this is an asynchronous using declaration.
     */
}
