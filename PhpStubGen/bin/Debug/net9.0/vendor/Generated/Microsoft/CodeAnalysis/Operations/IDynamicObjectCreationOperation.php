<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IDynamicObjectCreationOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an object creation with a dynamically bound constructor.  Current usage: (1) C# "new" expression with dynamic argument(s). (2) VB late bound "New" expression.
 */
interface IDynamicObjectCreationOperation extends \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\Operations\IObjectOrCollectionInitializerOperation $Initializer Object or collection initializer, if any.
     */
}
