<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.TypeInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TypeInfo extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\ITypeSymbol
     * The type of the expression represented by the syntax node. For expressions that do not have a type, null is returned. If the type could not be determined due to an error, then an IErrorTypeSymbol is returned.
     */
    public $Type;

    /**
     * @var \Microsoft\CodeAnalysis\NullabilityInfo
     * The top-level nullability information of the expression represented by the syntax node.
     */
    public $Nullability;

    /**
     * @var \Microsoft\CodeAnalysis\ITypeSymbol
     * The type of the expression after it has undergone an implicit conversion. If the type did not undergo an implicit conversion, returns the same as Type.
     */
    public $ConvertedType;

    /**
     * @var \Microsoft\CodeAnalysis\NullabilityInfo
     * The top-level nullability of the expression after it has undergone an implicit conversion. For most expressions, this will be the same as the type. It can change in situations such as implicit user-defined conversions that have a nullable return type.
     */
    public $ConvertedNullability;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @param \Microsoft\CodeAnalysis\TypeInfo $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
