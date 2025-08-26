<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IFieldSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a field in a class, struct or enum.
 */
interface IFieldSymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\ISymbol $AssociatedSymbol If this field serves as a backing variable for an automatically generated property or a field-like event, returns that property/event. Otherwise returns null. Note, the set of possible associated symbols might be expanded in the future to reflect changes in the languages.
     * @property bool $IsConst Returns true if this field was declared as "const" (i.e. is a constant declaration). Also returns true for an enum member.
     * @property bool $IsReadOnly Returns true if this field was declared as "readonly".
     * @property bool $IsVolatile Returns true if this field was declared as "volatile".
     * @property bool $IsFixedSizeBuffer Returns true if this field was declared as "fixed". Note that for a fixed-size buffer declaration, this.Type will be a pointer type, of which the pointed-to type will be the declared element type of the fixed-size buffer.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $Type Gets the type of this field.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $NullableAnnotation Gets the top-level nullability of this field.
     * @property bool $HasConstantValue Returns false if the field wasn't declared as "const", or constant value was omitted or erroneous. True otherwise.
     * @property \System\Object $ConstantValue Gets the constant value of this field
     * @property \Microsoft\CodeAnalysis\IFieldSymbol $OriginalDefinition Get the original definition of this symbol. If this symbol is derived from another symbol by (say) type substitution, this gets the original symbol, as it was defined in source or metadata.
     * @property \Microsoft\CodeAnalysis\IFieldSymbol $CorrespondingTupleField If this field represents a tuple element, returns a corresponding default element field. Otherwise returns null.
     */
}
