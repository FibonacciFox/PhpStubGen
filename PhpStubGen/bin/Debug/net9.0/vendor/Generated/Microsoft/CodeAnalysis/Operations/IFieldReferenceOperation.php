<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.IFieldReferenceOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a reference to a field.  Current usage: (1) C# field reference expression. (2) VB field reference expression.
 */
interface IFieldReferenceOperation extends \Microsoft\CodeAnalysis\Operations\IMemberReferenceOperation
{
    /**
     * @property \Microsoft\CodeAnalysis\IFieldSymbol $Field Referenced field.
     * @property bool $IsDeclaration If the field reference is also where the field was declared.
     */
}
