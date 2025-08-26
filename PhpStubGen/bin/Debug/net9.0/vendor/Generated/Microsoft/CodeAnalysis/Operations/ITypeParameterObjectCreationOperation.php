<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.ITypeParameterObjectCreationOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a creation of a type parameter object, i.e. new T(), where T is a type parameter with new constraint.  Current usage: (1) C# type parameter object creation expression. (2) VB type parameter object creation expression.
 */
interface ITypeParameterObjectCreationOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\IObjectOrCollectionInitializerOperation $Initializer Object or collection initializer, if any.
     */
}
