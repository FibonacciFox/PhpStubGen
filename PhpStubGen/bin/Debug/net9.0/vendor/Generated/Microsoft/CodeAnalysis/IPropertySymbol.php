<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IPropertySymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a property or indexer.
 */
interface IPropertySymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property bool $IsIndexer Returns whether the property is really an indexer.
     * @property bool $IsReadOnly True if this is a read-only property; that is, a property with no set accessor.
     * @property bool $IsWriteOnly True if this is a write-only property; that is, a property with no get accessor.
     * @property bool $IsWithEvents Returns true if this property is an auto-created WithEvents property that takes place of a field member when the field is marked as WithEvents.
     * @property bool $ReturnsByRef Returns true if this property returns by reference.
     * @property bool $ReturnsByRefReadonly Returns true if this property returns by reference a readonly variable.
     * @property \Microsoft\CodeAnalysis\RefKind $RefKind Returns the RefKind of the property.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $Type The type of the property.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $NullableAnnotation
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $GetMethod The 'get' accessor of the property, or null if the property is write-only.
     * @property \Microsoft\CodeAnalysis\IMethodSymbol $SetMethod The 'set' accessor of the property, or null if the property is read-only.
     * @property \Microsoft\CodeAnalysis\IPropertySymbol $OriginalDefinition The original definition of the property. If the property is constructed from another symbol by type substitution, OriginalDefinition gets the original symbol, as it was defined in source or metadata.
     * @property \Microsoft\CodeAnalysis\IPropertySymbol $OverriddenProperty Returns the overridden property, or null.
     */
}
