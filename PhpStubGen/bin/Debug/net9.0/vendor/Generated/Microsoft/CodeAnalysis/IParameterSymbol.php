<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.IParameterSymbol
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a parameter of a method or property.
 */
interface IParameterSymbol extends \Microsoft\CodeAnalysis\ISymbol
{
    /**
     * @property \Microsoft\CodeAnalysis\RefKind $RefKind Whether the parameter passed by value or by reference.
     * @property bool $IsParams Returns true if the parameter was declared as a parameter array.
     * @property bool $IsOptional Returns true if the parameter is optional.
     * @property bool $IsThis Returns true if the parameter is the hidden 'this' ('Me' in Visual Basic) parameter.
     * @property bool $IsDiscard Returns true if the parameter is a discard parameter.
     * @property \Microsoft\CodeAnalysis\ITypeSymbol $Type Gets the type of the parameter.
     * @property \Microsoft\CodeAnalysis\NullableAnnotation $NullableAnnotation Gets the top-level nullability of the parameter.
     * @property int $Ordinal Gets the ordinal position of the parameter. The first parameter has ordinal zero. The 'this' parameter ('Me' in Visual Basic) has ordinal -1.
     * @property bool $HasExplicitDefaultValue Returns true if the parameter specifies a default value to be passed when no value is provided as an argument to a call. The default value can be obtained with the DefaultValue property.
     * @property \System\Object $ExplicitDefaultValue Returns the default value of the parameter.
     * @property \Microsoft\CodeAnalysis\IParameterSymbol $OriginalDefinition Get the original definition of this symbol. If this symbol is derived from another symbol by (say) type substitution, this gets the original symbol, as it was defined in source or metadata.
     */
}
