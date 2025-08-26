<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.CommonConversion
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the common, language-agnostic elements of a conversion.
 */
class CommonConversion extends \System\ValueType
{
    /**
     * @var bool
     * Returns true if the conversion exists, as defined by the target language.
     */
    public $Exists;

    /**
     * @var bool
     * Returns true if the conversion is an identity conversion.
     */
    public $IsIdentity;

    /**
     * @var bool
     * Returns true if the conversion is an nullable conversion.
     */
    public $IsNullable;

    /**
     * @var bool
     * Returns true if the conversion is a numeric conversion.
     */
    public $IsNumeric;

    /**
     * @var bool
     * Returns true if the conversion is a reference conversion.
     */
    public $IsReference;

    /**
     * @var bool
     * Returns true if the conversion is an implicit (C#) or widening (VB) conversion.
     */
    public $IsImplicit;

    /**
     * @var bool
     * Returns true if the conversion is a user-defined conversion.
     */
    public $IsUserDefined;

    /**
     * @var \Microsoft\CodeAnalysis\IMethodSymbol
     * Returns the method used to perform the conversion for a user-defined conversion if  is true. Otherwise, returns null.
     */
    public $MethodSymbol;

}
