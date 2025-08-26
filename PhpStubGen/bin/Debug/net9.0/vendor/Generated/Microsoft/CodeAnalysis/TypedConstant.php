<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.TypedConstant
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a constant value used as an argument to a custom attribute.
 */
class TypedConstant extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\TypedConstantKind
     * The kind of the constant.
     */
    public $Kind;

    /**
     * @var \Microsoft\CodeAnalysis\ITypeSymbol
     * Returns the  of the constant, or null if the type can't be determined (error).
     */
    public $Type;

    /**
     * @var bool
     * True if the constant represents a null reference.
     */
    public $IsNull;

    /**
     * @var \System\Object
     * The value for a non-array constant.
     */
    public $Value;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\TypedConstant $other)
     */
    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
